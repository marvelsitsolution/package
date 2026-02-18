<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-400 leading-tight">
                    {{ __('Import Rows ' . str($import->className)->classBasename()->toString()) }}
                </h2>
                @isset($project)
                    @includeIf('backstage.partials.project-details')
                @endisset
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-700 dark:text-white shadow-xl sm:rounded-lg mb-2">
                <div class="p-4 flex flex-wrap space-x-2 space-y-2">
                    <dl class="w-1/2 sm:w-1/3 md:1/6">
                        <dt>Import Rows</dt>
                        <dd>{{ $import->total }}</dd>
                    </dl>
                    <dl class="w-1/2 sm:w-1/3 md:1/6">
                        <dt>Inserted</dt>
                        <dd>{{ $import->inserted }}</dd>
                    </dl>
                    <dl class="w-1/2 sm:w-1/3 md:1/6">
                        <dt>Failed</dt>
                        <dd>{{ $import->failed }}</dd>
                    </dl>
                    <dl class="w-1/2 sm:w-1/3 md:1/6">
                        <dt>Started At</dt>
                        <dd>{{ $import->started_at?->timezone('Asia/Kolkata')->format('d/m/Y h:i A') }}</dd>
                    </dl>
                    <dl class="w-1/2 sm:w-1/3 md:1/6">
                        <dt>Completed At</dt>
                        <dd>{{ $import->completed_at?->timezone('Asia/Kolkata')->format('d/m/Y h:i A') }}</dd>
                    </dl>
                    <dl class="w-1/2 sm:w-1/3 md:1/6">
                        <dt>Status</dt>
                        <dd>{{ $import->status->display() }}</dd>
                    </dl>
                </div>
            </div>
            <div class="bg-white dark:bg-gray-700 dark:text-white shadow-xl sm:rounded-lg">
                @isset($project)
                    @livewire('importer::imports-row-table', compact('project', 'import'))
                @else
                    @livewire('importer::imports-row-table', compact('import'))
                @endisset
            </div>
        </div>
    </div>
</x-app-layout>
