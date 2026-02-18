<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-400 leading-tight">
                {{ __('Projects') }}
            </h2>

            <div>
                @can('create', config('core.models.project'))
                    <a wire:navigate class="button" href="{{ route('backstage.logs.index', 'projects') }}">Logs</a>
                    <a class="button" href="{{ route('backstage.projects.create') }}">Add Project</a>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="w-full mx-auto py-1 px-4 sm:px-6 md:px-12 lg:px-16">
            <span class="text-bold my-1"></span>
            <div class="bg-white dark:bg-gray-800 dark:text-gray-300 shadow-xl sm:rounded-lg">
                @livewire(config('core.tables.projects'))
            </div>
        </div>
    </div>
</x-app-layout>
