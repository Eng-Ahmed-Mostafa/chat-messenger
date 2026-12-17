<?php

namespace Tests\Feature;

use App\Livewire\Chat;
use App\Livewire\GroupChat;
use App\Models\Group;
use App\Models\User;
use App\Support\Typing;
use Illuminate\Contracts\Broadcasting\Broadcaster;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Broadcast;
use Livewire\Livewire;
use Tests\TestCase;

class ChatMessagingTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A WebSocket server that is not running - the case that used to fail the
     * whole send request after the message was already stored.
     */
    private function breakBroadcasting(): void
    {
        Broadcast::extend('broken', fn () => new class implements Broadcaster
        {
            public function auth($request)
            {
                return true;
            }

            public function validAuthenticationResponse($request, $result)
            {
                return [];
            }

            public function broadcast(array $channels, $event, array $payload = [])
            {
                throw new \RuntimeException('WebSocket server unreachable');
            }
        });

        config(['broadcasting.default' => 'broken']);
    }

    private function groupWith(User ...$users): Group
    {
        $group = Group::create(['name' => 'Design team']);
        $group->users()->attach(array_map(fn (User $user) => $user->id, $users));

        return $group;
    }

    public function test_a_direct_message_is_saved_and_shown_when_the_websocket_is_down(): void
    {
        $this->breakBroadcasting();

        $sender = User::factory()->create(['name' => 'Ahmed']);
        $receiver = User::factory()->create(['name' => 'Sara']);

        Livewire::actingAs($sender)
            ->test(Chat::class, ['receiverId' => $receiver->id])
            ->set('newMessage', 'sent while reverb is off')
            ->call('sendMessage')
            ->assertHasNoErrors()
            ->assertSee('sent while reverb is off')
            ->assertSet('newMessage', '');

        $this->assertDatabaseHas('messages', [
            'sender_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'message' => 'sent while reverb is off',
        ]);
    }

    public function test_a_group_message_is_saved_and_shown_when_the_websocket_is_down(): void
    {
        $this->breakBroadcasting();

        $sender = User::factory()->create(['name' => 'Ahmed']);
        $member = User::factory()->create(['name' => 'Sara']);
        $group = $this->groupWith($sender, $member);

        Livewire::actingAs($sender)
            ->test(GroupChat::class, ['groupId' => $group->id])
            ->set('newMessage', 'group message without a socket')
            ->call('sendMessage')
            ->assertHasNoErrors()
            ->assertSee('group message without a socket');

        $this->assertDatabaseHas('group_messages', [
            'group_id' => $group->id,
            'sender_id' => $sender->id,
            'message' => 'group message without a socket',
        ]);
    }

    public function test_the_direct_chat_shows_the_other_person_typing(): void
    {
        $typer = User::factory()->create(['name' => 'Ahmed']);
        $reader = User::factory()->create(['name' => 'Sara']);

        Livewire::actingAs($typer)
            ->test(Chat::class, ['receiverId' => $reader->id])
            ->call('typing');

        Livewire::actingAs($reader)
            ->test(Chat::class, ['receiverId' => $typer->id])
            ->assertSee('Ahmed is typing...')
            ->assertSeeHtml('id="typing-indicator" class="sp-typing ');
    }

    public function test_a_person_does_not_see_their_own_typing_text(): void
    {
        $typer = User::factory()->create(['name' => 'Ahmed']);
        $reader = User::factory()->create(['name' => 'Sara']);

        Livewire::actingAs($typer)
            ->test(Chat::class, ['receiverId' => $reader->id])
            ->call('typing')
            ->assertDontSee('Ahmed is typing...')
            ->assertSeeHtml('id="typing-indicator" class="sp-typing is-hidden"');
    }

    public function test_the_group_chat_names_who_is_typing(): void
    {
        $typer = User::factory()->create(['name' => 'Ahmed']);
        $other = User::factory()->create(['name' => 'Omar']);
        $reader = User::factory()->create(['name' => 'Sara']);
        $group = $this->groupWith($typer, $other, $reader);

        Livewire::actingAs($typer)
            ->test(GroupChat::class, ['groupId' => $group->id])
            ->call('typing');

        Livewire::actingAs($reader)
            ->test(GroupChat::class, ['groupId' => $group->id])
            ->assertSee('Ahmed is typing...');
    }

    public function test_the_group_chat_lists_everyone_typing(): void
    {
        $ahmed = User::factory()->create(['name' => 'Ahmed']);
        $omar = User::factory()->create(['name' => 'Omar']);
        $reader = User::factory()->create(['name' => 'Sara']);
        $group = $this->groupWith($ahmed, $omar, $reader);

        Livewire::actingAs($ahmed)->test(GroupChat::class, ['groupId' => $group->id])->call('typing');
        Livewire::actingAs($omar)->test(GroupChat::class, ['groupId' => $group->id])->call('typing');

        Livewire::actingAs($reader)
            ->test(GroupChat::class, ['groupId' => $group->id])
            ->assertSee('Ahmed and Omar are typing...');
    }

    public function test_typing_text_disappears_when_the_person_stops(): void
    {
        $typer = User::factory()->create(['name' => 'Ahmed']);
        $reader = User::factory()->create(['name' => 'Sara']);

        Livewire::actingAs($typer)
            ->test(Chat::class, ['receiverId' => $reader->id])
            ->call('typing');

        $this->travel(Typing::TTL_SECONDS + 1)->seconds();

        Livewire::actingAs($reader)
            ->test(Chat::class, ['receiverId' => $typer->id])
            ->assertDontSee('Ahmed is typing...');
    }

    public function test_the_chat_page_carries_the_ids_the_browser_subscribes_with(): void
    {
        $me = User::factory()->create();
        $other = User::factory()->create();
        $group = $this->groupWith($me, $other);

        Livewire::actingAs($me)
            ->test(Chat::class, ['receiverId' => $other->id])
            ->assertSeeHtml('id="chat-root"')
            ->assertSeeHtml('data-receiver-id="'.$other->id.'"')
            ->assertSeeHtml('data-is-group="false"');

        Livewire::actingAs($me)
            ->test(GroupChat::class, ['groupId' => $group->id])
            ->assertSeeHtml('data-group-id="'.$group->id.'"')
            ->assertSeeHtml('data-is-group="true"');
    }
}
