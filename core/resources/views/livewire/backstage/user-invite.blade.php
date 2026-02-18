<div class="rounded shadow-xl bg-white dark:bg-gray-700">
    <div class="flex flex-wrap flex-col p-5">
        <dl class="mb-2">
            <dt>User Details</dt>
            <dd class="font-bold">{{ $user->name }} ({{ $user->email }})</dd>
        </dl>
        <div class="mb-2">
            <label>CC</label>
            <x-core::form.choices-input id="ccs_{{ $user->id }}" class="w-full"
                                        wire:model="ccs"></x-core::form.choices-input>
            <x-input-error for="ccs.*" class="mt-2"></x-input-error>
        </div>
        <div class="mb-2">
            <label>BCC</label>
            <x-core::form.choices-input id="bccs_{{ $user->id }}" class="w-full"
                                        wire:model="bccs"></x-core::form.choices-input>
            <x-input-error for="bccs.*" class="mt-2"></x-input-error>
        </div>
        <div class="mb-2 text-right">
            <button @click="showSendForm_{{ $user->id }} = false" class="px-3 py-2 bg-gray-600 text-white">Cancel
            </button>
            <button wire:click="submit" class="px-3 py-2 bg-blue-800 text-white">Invite</button>
        </div>
    </div>
</div>
