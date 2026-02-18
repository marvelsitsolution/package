<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between">
            <h2 class="font-semibold text-lg text-gray-800 leading-tight">
                {{ __('Mime') }}
            </h2>
            <a href="{{ route('backstage.mime.create') }}" class="button">
                {{ __('Create Mime') }}
            </a>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 dark:text-gray-300 shadow-xl sm:rounded-lg">
                @livewire(config('core.tables.media'))
            </div>
        </div>
    </div>
</x-app-layout>
