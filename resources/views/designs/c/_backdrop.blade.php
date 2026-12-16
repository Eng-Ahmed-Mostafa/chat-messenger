@php($people = \App\Support\Conversations::people())
@php($groups = \App\Support\Conversations::groups())
<div class="sf-home">
    <h1 class="sf-title">Who do you want to talk to?</h1>
    <div class="sf-search">
        <input type="search" placeholder="Search people and groups" tabindex="-1">
    </div>
    <p class="sf-hint">{{ $people->count() }} people &middot; {{ $groups->count() }} groups</p>
    <div class="sf-results">
        @foreach ($groups as $group)
            <div class="sf-row">
                <span class="sf-av">#</span>
                <span class="sf-name">{{ $group->name }}</span>
                <span class="sf-meta">Group</span>
            </div>
        @endforeach
        @foreach ($people->take(9) as $person)
            <div class="sf-row">
                <span class="sf-av">{{ mb_strtoupper(mb_substr($person->name, 0, 1)) }}</span>
                <span class="sf-name">{{ $person->name }}</span>
            </div>
        @endforeach
    </div>
</div>
