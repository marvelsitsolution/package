<x-form-section submit="submit">
    <x-slot name="title">
        {{ __('Company Details') }}
    </x-slot>

    <x-slot name="description">
        {{ __('Provide all the details to create a Company') }}
    </x-slot>

    <x-slot name="form">
        <div class="col-span-6 sm:col-span-4">
            <x-label for="company.name" value="{{ __('Company Name') }}"/>
            <x-input id="company.name" type="text" class="mt-1 block w-full" wire:model="company.name"/>
            <x-input-error for="company.name" class="mt-2"/>
        </div>
        <div class="col-span-6 sm:col-span-4">
            <x-label for="company_industry_id" value="{{ __('Select Industry') }}"/>
            <x-core::form.choices-select id="company_industry_id" type="text" class="mt-1 block w-full" wire:model="company.industry_id" :options="$industries"/>
            <x-input-error for="company.industry_id" class="mt-2"/>
        </div>
        <div class="col-span-6 sm:col-span-4">
            <x-label for="company.domain" value="{{ __('Domain for URL') }}"/>
            <div class="flex flex-wrap items-stretch w-full mb-4 relative">
                <div class="flex -mr-px">
                        <span class="flex items-center leading-normal bg-grey-lighter rounded rounded-r-none border border-r-0 border-grey-300 px-3 whitespace-no-wrap text-grey-dark text-sm">
                            {{ request()->getScheme() . '://' }}
                        </span>
                </div>
                <input id="company.domain" wire:model.blur="company.domain" type="text" class="flex-shrink flex-grow flex-auto border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" >
                <div class="flex -mr-px">
                        <span class="flex items-center leading-normal bg-grey-lighter rounded rounded-l-none border border-l-0 border-grey-300 px-3 whitespace-no-wrap text-grey-dark text-sm">
                            {{ '.' . request()->host() }}
                        </span>
                </div>
            </div>
            <x-input-error for="company.domain" class="mt-2"/>
        </div>
        <div class="col-span-6 sm:col-span-4">
            <x-label for="company_description" value="{{ __('Company Description') }}"/>
            <x-core::form.rich-text id="company_description" type="text" class="mt-1 block w-full" wire:model="company.description"/>
            <x-input-error for="company.description" class="mt-2"/>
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
