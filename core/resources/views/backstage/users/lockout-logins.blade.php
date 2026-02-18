<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-400 leading-tight">
                {{ __('Lockout Authentication Logs') }}
            </h2>

            <div>
                <a wire:navigate class="button" href="{{ route('backstage.users.create') }}">Add User</a>
                <a wire:navigate class="button" href="{{ route('backstage.users.failed-logins.index') }}">Failed
                    Logins</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="w-full mx-auto py-1 px-4 sm:px-6 md:px-12 lg:px-16">
            <div class="bg-white dark:bg-gray-800 dark:text-gray-300 shadow-xl sm:rounded-lg">

                @livewire('core::backstage.users.lockout-login-logs-table')
            </div>
        </div>
    </div>
</x-app-layout>
