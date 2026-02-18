<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-400 leading-tight">
            {{ __('View User') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="w-full mx-auto py-1 px-4 sm:px-6 md:px-12 lg:px-16">
            @livewire('core::backstage.users.user-form', ['user' => $user, 'disabled' => true])
        </div>
    </div>
</x-app-layout>
