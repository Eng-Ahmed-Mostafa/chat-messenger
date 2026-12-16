@component('layouts.designs.b')
<div class="b-head">
    <h1>Account</h1>
    <a href="{{ route('users') }}" class="b-new">Back to chats</a>
</div>
<div class="b-card">
    <div class="b-sec ds-form">
        <livewire:profile.update-profile-information-form />
    </div>
    <div class="b-sec ds-form">
        <livewire:profile.update-password-form />
    </div>
    <div class="b-sec ds-form">
        <livewire:profile.delete-user-form />
    </div>
</div>
@endcomponent
