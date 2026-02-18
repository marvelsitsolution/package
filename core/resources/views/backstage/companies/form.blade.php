<x-form-section submit="submit">
    <x-slot name="title">
        {{ __('Company Details') }}
    </x-slot>

    <x-slot name="description">
        {{ __('Provide all the details to create a Company') }}
    </x-slot>

    <x-slot name="form">
        <div class="col-span-6 sm:col-span-4">
            <x-label for="formData.data.name" value="{{ __('Company Name') }}"/>
            <x-input id="formData.data.name" type="text" class="mt-1 block w-full" wire:model="formData.data.name"/>
            <x-input-error for="formData.data.name" class="mt-2"/>
        </div>
        <div class="col-span-6 sm:col-span-4">
            <x-label for="company_industry_id" value="{{ __('Select Industry') }}"/>
            <x-core::form.choices-select id="company_industry_id" type="text" class="mt-1 block w-full" wire:model="formData.data.industry_id" :options="$industries"/>
            <x-input-error for="formData.data.industry_id" class="mt-2"/>
        </div>
        <div class="col-span-6 sm:col-span-4">
            <x-label for="formData.data.domain" value="{{ __('Domain for URL') }}"/>
            <div class="flex flex-wrap items-stretch w-full mb-4 relative">
                <div class="flex -mr-px">
                        <span class="flex items-center leading-normal bg-grey-lighter rounded rounded-r-none border text-grey-dark border-r-0 border-grey-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 px-3 whitespace-no-wrap text-sm">
                            {{ request()->getScheme() . '://' }}
                        </span>
                </div>
                <input id="formData.data.domain" wire:model.blur="formData.data.domain" type="text" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-none shadow-sm" >
                <div class="flex -mr-px">
                        <span class="flex items-center leading-normal bg-grey-lighter rounded rounded-l-none border text-grey-dark border-l-0 border-grey-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 px-3 whitespace-no-wrap text-sm">
                            {{ '.' . request()->host() }}
                        </span>
                </div>
            </div>
            <x-input-error for="formData.data.domain" class="mt-2"/>
        </div>
        <div class="col-span-6 sm:col-span-4">
            <x-label for="company_description" value="{{ __('Company Description') }}"/>
            <x-core::form.rich-text id="company_description" type="text" class="mt-1 block w-full" wire:model="formData.data.description"/>
            <x-input-error for="formData.data.description" class="mt-2"/>
        </div>
        <div class="col-span-6 sm:col-span-4">
            <x-label for="image" value="{{ __('Company Image') }}"/>
            <x-input id="image" type="file" class="mt-1 block w-full" wire:model="image"/>
            <x-input-error for="image" class="mt-2"/>
            @if($image)
                <span class="text-xs text-gray-400 my-1 block">Image Preview</span>
                <img src="{{ $image->temporaryUrl() }}" class="w-full"/>
            @elseif(isset($company->logo?->path))
                <span class="text-xs text-gray-400 my-1 block">Image Preview</span>
                <img src="{{ asset_cdn($company->logo->path) }}" class="w-full"/>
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
