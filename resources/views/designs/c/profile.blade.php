@component('layouts.designs.c')
<div class="c-page">
<div class="c-head">
    <h1>Account</h1>
    <a href="{{ route('users') }}" class="c-new">Back to chats</a>
</div>
<div class="c-card">
    <div class="c-sec ds-form">
        <livewire:profile.update-profile-information-form />
    </div>
    <div class="c-sec ds-form">
        <livewire:profile.update-password-form />
    </div>
    <div class="c-sec ds-form">
        <livewire:profile.delete-user-form />
    </div>
</div>
</div>
@endcomponent
