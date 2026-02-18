<x-form-section submit="submit">
    <x-slot name="title">
        {{ __('Mime Details') }}
    </x-slot>

    <x-slot name="description">
        {{ __('Provide all the details to create a Mime') }}
    </x-slot>

    <x-slot name="form">
        <div class="col-span-6 sm:col-span-4">
            <x-label for="mime.extension" value="{{ __('Mime Extension') }}"/>
            <x-input id="mime.extension" type="text" class="mt-1 block w-full"
                     wire:model.defer="mime.extension"/>
            <x-input-error for="mime.extension" class="mt-2"/>
        </div>
        <div class="col-span-6 sm:col-span-4 mt-2">
            <x-label for="mime.description" value="{{ __('Mime Description') }}"/>
            <x-core::form.rich-text id="mime_description" type="text" class="mt-1 block w-full"
                                    wire:model.defer="mime.description"/>
            <x-input-error for="mime.description" class="mt-2"/>
        </div>
        <div class="col-span-6 sm:col-span-4">
            <x-label for="mime.mime" value="{{ __('Mime') }}"/>
            <x-input id="mime.mime" type="text" class="mt-1 block w-full"
                     wire:model.defer="mime.mime"/>
            <x-input-error for="mime.mime" class="mt-2"/>
        </div>
    </x-slot>

    <x-slot name="actions">
        <x-action-message class="mr-3" on="saved">
            {{ __('Saved.') }}
        </x-action-message>

        <x-button wire:loading.attr="disabled">
            {{ __('Save') }}
        </x-button>
    </x-slot>
</x-form-section>
