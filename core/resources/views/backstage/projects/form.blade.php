<x-form-section submit="submit">
    <x-slot name="title">
        {{ __('Projects Details') }}
    </x-slot>

    <x-slot name="description">
        {{ __('Provide all the details to create a Project') }}
    </x-slot>

    <x-slot name="form">
        <div class="col-span-6 sm:col-span-4">
            <x-label for="project_group_id" value="{{ __('Select Group') }}"/>
            <x-core::form.choices-select :disabled="$disabled ?? false" id="project_group_id" type="text"
                                         class="mt-1 block w-full" wire:model="formData.data.group_id"
                                         :options="$groups"/>
            <x-input-error for="formData.data.group_id" class="mt-2"/>
        </div>
        <div class="col-span-6 sm:col-span-4">
            <x-label for="project_company_id" value="{{ __('Select Company') }}"/>
            <x-core::form.choices-select :disabled="$disabled ?? false" id="project_company_id" type="text"
                                         class="mt-1 block w-full" wire:model.live="formData.data.company_id"
                                         :options="$companies"/>
            <x-input-error for="formData.data.company_id" class="mt-2"/>
        </div>
        @if(isset($formData->data['company_id']))
            <div class="col-span-6 sm:col-span-4">
                <x-label for="formData.data.name" value="{{ __('Name') }}"/>
                <x-input :disabled="$disabled ?? false" id="formData.data.name" type="text" class="mt-1 block w-full"
                         wire:model="formData.data.name"/>
                <x-input-error for="formData.data.name" class="mt-2"/>
            </div>
            <div class="col-span-6 sm:col-span-4">
                <x-label for="formData.data.slug" value="{{ __('Project URL for WhatsApp sharing') }}"/>
                <div class="flex flex-wrap items-stretch w-full mb-4 relative">
                    <div class="flex -mr-px">
                        <span
                            class="flex items-center leading-normal bg-grey-lighter rounded rounded-r-none border text-grey-dark border-r-0 border-grey-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 px-3 whitespace-no-wrap text-sm">
                            {{ request()->getScheme() . '://' . $project?->company?->domain .'.' . request()->host() . '/' }}
                        </span>
                    </div>
                    <input @if(isset($disabled) and $disabled) disabled @endif id="formData.data.slug"
                           wire:model.blur="formData.data.slug" type="text"
                           class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md rounded-l-none shadow-sm">
                </div>
                <x-input-error for="formData.data.slug" class="mt-2"/>
            </div>
            <div class="col-span-6 sm:col-span-4" wire:key="landing-{{ $project->company_id }}">
                <x-label for="project_settings_landing_page_{{ $project->company_id }}" value="{{ __('Project Landing Page') }}"/>
                <x-core::form.choices-select :disabled="$disabled ?? false" id="project_settings_landing_page_{{ $project->company_id }}"
                                             class="mt-1 block w-full" wire:model="formData.settings.landing_page"
                                             :options="$landing_page_types"/>
                <x-input-error for="formData.settings.landing_page" class="mt-2"/>
            </div>
            <div class="col-span-6 sm:col-span-4">
                <x-label for="formData.settings.token" value="{{ __('API Token') }}"/>
                <x-input :disabled="$disabled ?? false" readonly id="formData.settings.token" type="text" class="mt-1 block w-full"
                         wire:model="formData.settings.token"/>
                <x-input-error for="formData.settings.token" class="mt-2"/>
            </div>
            <div class="col-span-6 sm:col-span-4">
                <x-label for="formData.settings.external_domain" value="{{ __('External Domain for React based projects') }}"/>
                <x-input :disabled="$disabled ?? false" readonly id="formData.settings.external_domain" type="text" class="mt-1 block w-full"
                         wire:model="formData.settings.external_domain"/>
                <x-input-error for="formData.settings.external_domain" class="mt-2"/>
            </div>
            <div class="col-span-6 sm:col-span-4" wire:key="landing-{{ $project->company_id }}">
                <x-label for="project_settings_default_reporting_{{ $project->company_id }}" value="{{ __('Project Reporting Column') }}"/>
                <x-core::form.choices-select :disabled="$disabled ?? false" id="project_settings_default_reporting_{{ $project->company_id }}"
                                             class="mt-1 block w-full" wire:model="formData.settings.default_reporting"
                                             :options="$default_reporting"/>
                <x-input-error for="formData.settings.default_reporting" class="mt-2"/>
            </div>
            <div class="col-span-6 sm:col-span-4">
                <x-label for="formData.settings.form_title" value="{{ __('Form Title') }}"/>
                <x-input :disabled="$disabled ?? false" id="formData.settings.form_title" type="text"
                         class="mt-1 block w-full" wire:model="formData.settings.form_title"/>
                <x-input-error for="formData.settings.form_title" class="mt-2"/>
            </div>
            <div class="col-span-6 sm:col-span-4">
                <x-label for="formData.settings.seo_title" value="{{ __('SEO Title') }}"/>
                <x-input :disabled="$disabled ?? false" id="formData.settings.seo_title" type="text" class="mt-1 block w-full"
                         wire:model="formData.settings.seo_title"/>
                <x-input-error for="formData.settings.seo_title" class="mt-2"/>
            </div>
            <div class="col-span-6 sm:col-span-4">
                <x-label for="formData.settings.seo_description" value="{{ __('SEO Description') }}"/>
                <x-core::form.textarea :disabled="$disabled ?? false" id="formData.settings.seo_description" type="text"
                                       class="mt-1 block w-full" wire:model="formData.settings.seo_description"/>
                <x-input-error for="formData.settings.seo_description" class="mt-2"/>
            </div>

            <x-core::form.upload-field field="logo" label="Logo" :local="$logo ?? null" :object="$project->logo" resource="project"/>

            <x-core::form.upload-field field="top_banner" label="Top Banner" :local="$top_banner ?? null" :object="$project->top_banner"
                                       resource="project"/>

            <x-core::form.upload-field field="bottom_banner" label="Bottom Banner" :local="$bottom_banner ?? null" :object="$project->bottom_banner"
                                       resource="project"/>

            <div class="col-span-6 sm:col-span-4" wire:key="features-{{ $project->company_id }}">
                <x-label for="selected_features_{{ $project->company_id }}" value="{{ __('Features') }}"/>
                <x-core::form.choices-multi-select :disabled="$disabled ?? false" id="selected_features_{{ $project->company_id }}"
                                                   :remove-items="true" :remove-item-button="true"
                                                   class="mt-1 block w-full" wire:model.live="formData.selected_features"
                                                   :options="$features"/>
                <x-input-error for="formData.selected_features" class="mt-2"/>
            </div>
            @if(in_array(\App\Enums\FeatureType::EmployeeLoginPassword->value, $formData->selected_features))
                <div class="col-span-6 sm:col-span-4">
                    <x-label for="formData.settings.password" value="{{ __('Project Common Password') }}"/>
                    <x-input :disabled="$disabled ?? false" id="formData.settings.password" type="text" class="mt-1 block w-full"
                             wire:model="formData.settings.password"/>
                    <x-input-error for="formData.settings.password" class="mt-2"/>
                </div>
            @endif
            <div class="col-span-6 sm:col-span-4">
                <x-label for="settings_css_{{ $project->company_id }}" value="{{ __('Customize CSS for this Project') }}"/>
                <x-core::form.textarea :disabled="$disabled ?? false" id="settings_css_{{ $project->company_id }}"
                                         class="mt-1 block w-full" wire:model="formData.settings.css"/>
                <x-input-error for="formData.settings.css" class="mt-2"/>
            </div>
            <div class="col-span-6 sm:col-span-4">
                <x-label for="formData.settings.primary_color_{{ $project->company_id }}" value="{{ __('Primary Color') }}"/>
                <x-input :disabled="$disabled ?? false" type="color" id="formData.settings.primary_color_{{ $project->company_id }}"
                         class="mt-1 block w-full" wire:model="formData.settings.primary_color"/>
                <x-input-error for="formData.settings.primary_color" class="mt-2"/>
            </div>
            <div class="col-span-6 sm:col-span-4">
                <x-label for="formData.settings.secondary_color_{{ $project->company_id }}" value="{{ __('Secondary Color') }}"/>
                <x-input :disabled="$disabled ?? false" type="color" id="formData.settings.secondary_color_{{ $project->company_id }}"
                         class="mt-1 block w-full" wire:model="formData.settings.secondary_color"/>
                <x-input-error for="formData.settings.secondary_color" class="mt-2"/>
            </div>
            <div class="col-span-6 sm:col-span-4">
                <x-label for="formData.settings.accent_color_{{ $project->company_id }}" value="{{ __('Accent Color') }}"/>
                <x-input :disabled="$disabled ?? false" type="color" id="formData.settings.accent_color_{{ $project->company_id }}"
                         class="mt-1 block w-full" wire:model="formData.settings.accent_color"/>
                <x-input-error for="formData.settings.accent_color" class="mt-2"/>
            </div>
            <div class="col-span-6 sm:col-span-4">
                <x-label for="formData.settings.background_color_{{ $project->company_id }}" value="{{ __('Background Color') }}"/>
                <x-input :disabled="$disabled ?? false" type="color" id="formData.settings.background_color_{{ $project->company_id }}"
                         class="mt-1 block w-full" wire:model="formData.settings.background_color"/>
                <x-input-error for="formData.settings.background_color" class="mt-2"/>
            </div>
            <div class="col-span-6 sm:col-span-4">
                <x-label for="formData.settings.text_color_{{ $project->company_id }}" value="{{ __('Text Color') }}"/>
                <x-input :disabled="$disabled ?? false" type="color" id="formData.settings.text_color_{{ $project->company_id }}"
                         class="mt-1 block w-full" wire:model="formData.settings.text_color"/>
                <x-input-error for="formData.settings.text_color" class="mt-2"/>
            </div>
            <div class="col-span-6 sm:col-span-4">
                <x-label for="formData_data_expires_at" value="{{ __('Expires On') }}"/>
                <x-core::form.datetime :disabled="$disabled ?? false" id="formData_data_expires_at"
                         class="mt-1 block w-full" wire:model="formData.data.expires_at"
                                       value="{{ $formData->data['expires_at'] ?? null }}"/>
                <x-input-error for="formData.data.expires_at" class="mt-2"/>
            </div>
        @endif
    </x-slot>

    <x-slot name="actions">
        <x-action-message class="mr-3" on="saved">
            {{ __('Saved.') }}
        </x-action-message>

        <x-button :disabled="$disabled ?? false" wire:loading.attr="disabled">
            {{ __('Save') }}
        </x-button>
    </x-slot>
</x-form-section>
