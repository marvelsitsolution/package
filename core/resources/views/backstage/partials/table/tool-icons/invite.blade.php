@if($row->ott)
    <div x-data="{showSendForm_{{ $row->id }}: false}" x-init="
        Livewire.on('invited_{{ $row->id }}', userId => {
            this.showSendForm_{{ $row->id }} = false;
        });
        setTimeout(() => document.getElementById('showSendFormContainer_{{ $row->id }}').classList.remove('hidden'), 400);
    ">
        <a @click="showSendForm_{{ $row->id }} = true" class="table-tool cursor-pointer">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                 stroke="currentColor" class="w-6 h-6 inline text-sm text-green-800 dark:text-green-600">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/>
            </svg>
        </a>
        <div x-show="showSendForm_{{ $row->id }}" @click.outside="showSendForm_{{ $row->id }} = false"
             id="showSendFormContainer_{{ $row->id }}"
             class="fixed top-0 left-0 w-full h-screen z-10 bg-black bg-opacity-50 hidden">
            <div class="flex h-screen">
                <div class="w-1/3 m-auto">
                    @livewire('core::backstage.users.user-invite', ['user' => $row], key('user-invite-form-' . $row->id))
                </div>
            </div>
        </div>
    </div>
@endif
