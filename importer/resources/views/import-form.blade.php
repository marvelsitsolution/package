<div class="p-6">
    <x-form-section submit="submit">
        <x-slot name="title">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-400 leading-tight">
                {{ __('Import Details ' . str($model)->headline()->plural()) }}
            </h2>
        </x-slot>

        <x-slot name="description">
            {{ __('Provide all the details to create a ' . $title) }}
        </x-slot>

        <x-slot name="form">
            <div class="col-span-6 sm:col-span-4">
                <x-label for="file" value="{{ __('Select CSV File') }}"/>
                <x-input id="file" type="file" class="mt-1 block w-full" wire:model.defer="file"/>
                <x-input-error for="file" class="mt-2"/>
            </div>
        </x-slot>

        <x-slot name="actions">
            <x-action-message class="mr-3" on="saved">
                {{ __('Saved.') }}
            </x-action-message>

            <x-button wire:loading.attr="disabled">
                {{ __('Upload') }}
            </x-button>
        </x-slot>
    </x-form-section>
</div>
