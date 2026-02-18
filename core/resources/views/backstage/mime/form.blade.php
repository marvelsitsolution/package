<x-form-section submit="submit">
    <x-slot name="title">
        {{ __('Mime Details') }}
    </x-slot>

    <x-slot name="description">
        {{ __('Provide all the details to create a Mime') }}
    </x-slot>

    <x-slot name="form">
        <div class="col-span-6 sm:col-span-4">
            <x-label for="formData.data.extension" value="{{ __('Mime Extension') }}"/>
            <x-input id="formData.data.extension" type="text" class="mt-1 block w-full"
                     wire:model.defer="formData.data.extension"/>
            <x-input-error for="formData.data.extension" class="mt-2"/>
        </div>
        <div class="col-span-6 sm:col-span-4 mt-2">
            <x-label for="formData.data.description" value="{{ __('Mime Description') }}"/>
            <x-core::form.rich-text id="mime_description" type="text" class="mt-1 block w-full"
                                    wire:model.defer="formData.data.description"/>
            <x-input-error for="formData.data.description" class="mt-2"/>
        </div>
        <div class="col-span-6 sm:col-span-4">
            <x-label for="formData.data.mime" value="{{ __('Mime') }}"/>
            <x-input id="formData.data.mime" type="text" class="mt-1 block w-full"
                     wire:model.defer="formData.data.mime"/>
            <x-input-error for="formData.data.mime" class="mt-2"/>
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
