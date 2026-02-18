<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-400 leading-tight">
                    {{ __('Import ' . str($model)->headline()->plural()) }}
                </h2>
                @isset($project)
                    @includeIf('backstage.partials.project-details')
                @endisset
            </div>

            <div>
                @isset($project)
                    <a class="button"
                       href="{{ route('backstage.projects.'.$resourceName.'.index', array_merge([$project], request()->query())) }}">
                        {{ str($resourceName)->headline()->plural() }}
                    </a>
                    <a class="button"
                       href="{{ route('backstage.projects.imports.download', array_merge([$project, $model], request()->query())) }}">
                        Download Sample CSV
                    </a>
                    <a class="button"
                       href="{{ route('backstage.projects.'.$resourceName.'.create', array_merge([$project], request()->query())) }}">
                        Add {{ str($resourceName)->singular()->headline() }}
                    </a>
                @else
                    <a class="button"
                       href="{{ route('backstage.'.$resourceName.'.index', request()->query()) }}">
                        {{ str($resourceName)->headline()->plural() }}
                    </a>
                    <a class="button"
                       href="{{ route('backstage.imports.download', array_merge([$model], request()->query())) }}">
                        Download Sample CSV
                    </a>
                    <a class="button"
                       href="{{ route('backstage.'.$resourceName.'.create', request()->query()) }}">
                        Add {{ str($resourceName)->singular()->headline() }}
                    </a>
                @endisset
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-700 dark:text-white shadow-xl sm:rounded-lg mb-2">
                @livewire('importer::import-form', ['project' => $project ?? null] + compact('model'))
            </div>
            <div class="bg-white dark:bg-gray-700 dark:text-white shadow-xl sm:rounded-lg">
                @livewire('importer::imports-table', ['project' => $project ?? null] + compact('model'))
            </div>
        </div>
    </div>
</x-app-layout>
