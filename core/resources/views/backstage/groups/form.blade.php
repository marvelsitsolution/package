<x-form-section submit="submit">
    <x-slot name="title">
        {{ __('Group Details') }}
    </x-slot>

    <x-slot name="description">
        {{ __('Provide all the details to create a Group') }}
    </x-slot>

    <x-slot name="form">
        <div class="col-span-6 sm:col-span-4">
            <x-label for="formData.data.name" value="{{ __('Group Name') }}"/>
            <x-input id="formData.data.name" type="text" class="mt-1 block w-full" wire:model="formData.data.name"/>
            <x-input-error for="formData.data.name" class="mt-2"/>
        </div>
        <div class="col-span-6 sm:col-span-4">
            <x-label for="group_start_date" value="{{ __('Start Date') }}"/>
            <x-core::form.date id="group_start_date" type="text" class="mt-1 block w-full"
                               wire:model="formData.data.start_date"/>
            <x-input-error for="formData.data.start_date" class="mt-2"/>
        </div>
        <x-core::form.upload-field field="logo" label="Logo" wire="" :local="$logo ?? null"
                                   :object="$group->logo"
                                   resource="groups"/>

        <div class="col-span-6 sm:col-span-4">
            <hr class="my-2"/>
            <h2 class="text-medium text-gray-800 dark:text-gray-400 text-lg">Support Details</h2>
        </div>

        <x-core::form.text-field field="formData.support.name" label="Name" type="text"/>
        <x-core::form.text-field field="formData.support.email" label="Email" type="email"/>
        <x-core::form.text-field field="formData.support.mobile" label="Mobile Number" type="number" step="1" maxlength="10"/>
        <div class="col-span-6 sm:col-span-4">
            <x-label for="support_types" value="{{ __('Support Type List') }}"/>
            <x-core::form.choices-input id="support_types" type="text" class="mt-1 block w-full" wire:model="formData.support.types"/>
            <x-input-error for="formData.support.types" class="mt-2"/>
        </div>

        <div class="col-span-6 sm:col-span-4">
            <hr class="my-2"/>
            <h2 class="text-medium text-gray-800 dark:text-gray-400 text-lg">Wati Configuration - WhatsApp Customized Notifications</h2>
        </div>
        <x-core::form.text-field field="formData.wati.endpoint" label="Endpoint" type="url"/>
        <x-core::form.text-field field="formData.wati.tenant_id" label="Tenant ID" type="text"/>
        <x-core::form.text-field field="formData.wati.token" label="Token" type="text"/>
        <x-core::form.text-field field="formData.wati.activate_account_template" label="Activate Account Template" type="text"/>
        <x-core::form.text-field field="formData.wati.account_activation_complete_template"
                                 label="Account Activation Complete Template" type="text"/>
        <x-core::form.text-field field="formData.wati.daily_report_template" label="Daily Report Template" type="text"/>
        <x-core::form.text-field field="formData.wati.weekly_report_template" label="Weekly Report Template" type="text"/>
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
