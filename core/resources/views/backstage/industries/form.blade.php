<x-form-section submit="submit">
    <x-slot name="title">
        {{ __('Industry Details') }}
    </x-slot>

    <x-slot name="description">
        {{ __('Provide all the details to create a Industry') }}
    </x-slot>

    <x-slot name="form">
        <div class="col-span-6 sm:col-span-4">
            <x-label for="formData.data.name" value="{{ __('Industry Name') }}"/>
            <x-input id="formData.data.name" type="text" class="mt-1 block w-full" wire:model="formData.data.name"/>
            <x-input-error for="formData.data.name" class="mt-2"/>
        </div>
        <div class="col-span-6 sm:col-span-4">
            <x-label for="formData.data.description" value="{{ __('Industry Description') }}"/>
            <x-core::form.rich-text id="industry_description" type="text" class="mt-1 block w-full" wire:model="formData.data.description"/>
            <x-input-error for="formData.data.description" class="mt-2"/>
        </div>
        <div class="col-span-6 sm:col-span-4">
            <x-label for="image" value="{{ __('Industry Image') }}"/>
            <x-input id="image" type="file" class="mt-1 block w-full" wire:model="image"/>
            <x-input-error for="image" class="mt-2"/>
            @if($image)
                <span class="text-xs text-gray-400 my-1 block">Image Preview</span>
                <img src="{{ $image->temporaryUrl() }}" class="w-full"/>
            @elseif(isset($industry->logo->path))
                <span class="text-xs text-gray-400 my-1 block">Image Preview</span>
                <img src="{{ asset_cdn($industry->logo->path) }}" class="w-full"/>
            @endif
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
