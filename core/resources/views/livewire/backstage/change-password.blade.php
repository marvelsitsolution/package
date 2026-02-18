<div class="rounded shadow-xl bg-white dark:bg-gray-700" wire:key="user-{{ $user->id }}">
    <div class="flex flex-wrap flex-col p-5">
        <dl class="mb-2">
            <dt>User Details</dt>
            <dd class="font-bold">{{ $user->name }} ({{ $user->email }})</dd>
        </dl>
        <form wire:submit="submit">
            <div class="mb-2">
                <label for="new_password" class="block font-medium text-xs text-gray-700">New Password</label>
                @if($livewire_v3)
                    <input id="new_password" type="text"
                           class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                           wire:model̵="new_password" value="{{ $new_password }}"/>
                @else
                    <input id="new_password" type="text"
                           class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                           wire:model.defer="new_password" value="{{ $new_password }}"/>
                @endif
                @error('new_password')
                <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-2 text-right">
                <button @click="showChangePasswordForm_{{ $user->id }} = false" type="button"
                        class="px-3 py-2 bg-gray-600 text-white">
                    Cancel
                </button>
                <button wire:click="autoGenerate" type="button" class="px-3 py-2 bg-gray-600 text-white">
                    Generate Password
                </button>
                <button type="submit" class="px-3 py-2 bg-blue-800 text-white">Change Password</button>
            </div>
        </form>
    </div>
</div>
