<x-form-section submit="submit">
    <x-slot name="title">
        {{ __('User Agent Details') }}
    </x-slot>

    <x-slot name="description">
        {{ __('Provide all the details to create a User Agent') }}
    </x-slot>

    <x-slot name="form">
        <div class="col-span-6 sm:col-span-4">
            <x-label for="formData.data.user_agent" value="{{ __('User Agent') }}"/>
            <x-input id="formData.data.user_agent" type="text" class="mt-1 block w-full" wire:model="formData.data.user_agent"/>
            <x-input-error for="formData.data.user_agent" class="mt-2"/>
        </div>
        <div class="col-span-6 sm:col-span-4">
            <x-label for="formData.data.browser" value="{{ __('Browser') }}"/>
            <x-input id="formData.data.browser" type="text" class="mt-1 block w-full" wire:model="formData.data.browser"/>
            <x-input-error for="formData.data.browser" class="mt-2"/>
        </div>
        <div class="col-span-6 sm:col-span-4">
            <x-label for="formData.data.browser_version" value="{{ __('Browser Version') }}"/>
            <x-input id="formData.data.browser_version" type="text" class="mt-1 block w-full" wire:model="formData.data.browser_version"/>
            <x-input-error for="formData.data.browser_version" class="mt-2"/>
        </div>
        <div class="col-span-6 sm:col-span-4">
            <x-label for="formData.data.platform" value="{{ __('Platform') }}"/>
            <x-input id="formData.data.platform" type="text" class="mt-1 block w-full" wire:model="formData.data.platform"/>
            <x-input-error for="formData.data.platform" class="mt-2"/>
        </div>
        <div class="col-span-6 sm:col-span-4">
            <x-label for="formData.data.platform_version" value="{{ __('Platform Version') }}"/>
            <x-input id="formData.data.platform_version" type="text" class="mt-1 block w-full" wire:model="formData.data.platform_version"/>
            <x-input-error for="formData.data.platform_version" class="mt-2"/>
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
