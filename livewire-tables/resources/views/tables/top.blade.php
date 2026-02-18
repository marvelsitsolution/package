<div class="flex flex-wrap flex-col md:flex-row justify-between p-2">
    <div class="ml-0 pl-0 text-2xl">
        @isset($extraFilter)
            <div class="table-filters">
                @if(view()->exists($extraFilter))
                    @include($extraFilter)
                @elseif(view()->exists(config('livewire-tables.filters_dir') . '.' . $extraFilter))
                    @include(config('livewire-tables.filters_dir') . '.' . $extraFilter)
                @else
                    @includeIf('core::backstage.partials.filters.' . $extraFilter)
                @endif
            </div>
        @endisset

    </div>
    <div class="flex flex-wrap justify-between">
        <label for="limit" class="pt-2 px-2 text-white dark:text-gray-400">Limit</label>
        <select wire:model.live="limit" id="limit"
                class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
            @foreach($perPage as $count)
                <option value="{{ $count }}">{{ $count }}</option>
            @endforeach
        </select>

        @if($hasSearch)
            <input wire:model.live.debounce.500ms="search" type="text" placeholder="Search..."
                   class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
        @endif
        @if(isset($hasExports) && $hasExports)
            <button class="mt-2 md:mt-0 button h-10 ml-2" type="button" wire:click.prevent="export">Export</button>
        @endif
    </div>
</div>

