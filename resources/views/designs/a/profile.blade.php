@component('layouts.designs.a')
<div class="a-page">
    <div class="a-pane">
        <div class="a-pane-head">
            <div>
                <h1 class="a-title">Account</h1>
                <p class="a-sub">Profile, password and account removal</p>
            </div>
            <a href="{{ route('users') }}" class="a-new">Back to chats</a>
        </div>
        <div class="a-sec ds-form">
            <livewire:profile.update-profile-information-form />
        </div>
        <div class="a-sec ds-form">
            <livewire:profile.update-password-form />
        </div>
        <div class="a-sec ds-form">
            <livewire:profile.delete-user-form />
        </div>
    </div>
</div>
@endcomponent
