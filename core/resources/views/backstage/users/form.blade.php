<x-form-section submit="submit">
    <x-slot name="title">
        {{ __('Users Details') }}
    </x-slot>

    <x-slot name="description">
        {{ __('Provide all the details to create a User') }}
    </x-slot>

    <x-slot name="form">
        <div class="col-span-6 sm:col-span-4">
            <x-label for="formData.data.name" value="{{ __('Name') }}"/>
            <x-input id="formData.data.name" type="text" class="mt-1 block w-full" wire:model="formData.data.name"/>
            <x-input-error for="formData.data.name" class="mt-2"/>
        </div>
        <div class="col-span-6 sm:col-span-4">
            <x-label for="formData.data.email" value="{{ __('Email') }}"/>
            <x-input id="formData.data.email" type="email" class="mt-1 block w-full" wire:model="formData.data.email"/>
            <x-input-error for="formData.data.email" class="mt-2"/>
        </div>
        <div class="col-span-6 sm:col-span-4">
            <x-label for="formData.data.mobile" value="{{ __('Mobile') }}"/>
            <x-input id="formData.data.mobile" type="text" class="mt-1 block w-full" wire:model="formData.data.mobile"/>
            <x-input-error for="formData.data.mobile" class="mt-2"/>
        </div>
        <div class="col-span-6 sm:col-span-4">
            <x-label for="formData.data.role" value="{{ __('Select Role') }}"/>
            <x-core::form.choices-select id="user_role" class="mt-1 block w-full" wire:model="formData.data.role"
                                         :options="$roles"/>
            <x-input-error for="formData.data.role" class="mt-2"/>

        </div>
        @if($user->role?->value > \SaiAshirwadInformatia\Core\Enums\Role::Super_admin->value)
            <div class="col-span-6 sm:col-span-4" wire:key="{{ 'role-' . auth()->user()->role->value }}">
                <x-label for="user_group" value="{{ __('Group') }}"/>
                <x-core::form.choices-select id="user_group" class="mt-1 block w-full" wire:model="formData.data.group_id"
                                             :options="$groups"/>
                <x-input-error for="formData.data.group_id" class="mt-2"/>
            </div>
        @endif
        @if(config('core.modules.projects'))
            <div class="col-span-6 sm:col-span-4" wire:key="{{ 'role--' . auth()->user()->role->value }}">
                <x-label for="selected_projects" value="{{ __('Project Access') }}"/>
                <x-core::form.choices-multi-select id="selected_projects" class="mt-1 block w-full"
                                                   wire:model="formData.selected_projects" :removeItems="true"
                                                   :removeItemButton="true"
                                                   :options="$projects"/>
                <x-input-error for="formData.selected_projects" class="mt-2"/>
            </div>
        @endif
        <div class="col-span-6 sm:col-span-4">
            <x-label for="cc" value="{{ __('Send Activation Email CC to') }}"/>
            <x-core::form.choices-input id="cc" type="text" class="mt-1 block w-full" wire:model="formData.cc"/>
            <x-input-error for="formData.cc" class="mt-2"/>
            <p class="text-sm text-slate-700 dark:text-slate-400">Multiple email address can be added as comma
                separated</p>
        </div>
        <div class="col-span-6 sm:col-span-4">
            <x-label value="{{ __('Additional Configs') }}"/>
            <label class="font-medium text-sm text-gray-700 dark:text-gray-300">
                <input wire:model="formData.data.whatsapp_optin" type="checkbox"
                       class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800"/>
                {{ __('Send WhatsApp Invite') }}
            </label>
            <x-input-error for="formData.data.whatsapp_optin" class="mt-2"/>
            <p class="text-sm text-slate-700 dark:text-slate-400">Once opted in, regular WhatsApp Messages would be
                sent!</p>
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
