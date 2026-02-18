
<div x-data="{showChangePasswordForm_{{ $row->id }}: false}" x-init="
        Livewire.on('passwordChanged_{{ $row->id }}', userId => {
            this.showChangePasswordForm_{{ $row->id }} = false;
        });
        setTimeout(() => document.getElementById('showChangePasswordFormContainer_{{ $row->id }}').classList.remove('hidden'), 400);
    ">
    <a @click="showChangePasswordForm_{{ $row->id }} = true" class="table-tool cursor-pointer">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
             stroke="currentColor" class="w-6 h-6 inline text-sm text-purple-800 dark:text-purple-600">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/>
        </svg>
    </a>
    <div x-show="showChangePasswordForm_{{ $row->id }}"
         @click.outside="showChangePasswordForm_{{ $row->id }} = false"
         id="showChangePasswordFormContainer_{{ $row->id }}"
         class="fixed top-0 left-0 w-full h-screen z-10 bg-black bg-opacity-50 hidden">
        <div class="flex h-screen">
            <div class="w-full sm:w-1/2 lg:w-1/3 m-auto">
                @livewire('core::backstage.users.change-password', ['user' => $row], key('user-change-password-' . $row->id))
            </div>
        </div>
    </div>
</div>

