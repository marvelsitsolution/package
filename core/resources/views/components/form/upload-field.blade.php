@props(['field', 'label', 'class', 'wire', 'local', 'object', 'resource'])

<div class="{!! ($class ?? 'col-span-6 sm:col-span-4') !!}">
    <x-core::form.label for="{{ str($field)->replace('.', '_') }}" value="{{ $label }}"/>
    <input @disabled($disabled ?? false) id="{{ str($field)->replace('.', '_') }}" type="file"
           class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 file:border-0 file:p-2 file:cursor-pointer file:rounded-l-full file:bg-gray-50 file:dark:bg-gray-700 file:dark:border-gray-600 file:dark:placeholder-gray-400"
           wire:model{{ isset($wire) ? '.' . $wire : '' }}="{{ $field }}"/>
    <x-core::form.input-error for="{{ $field }}" class="mt-2"/>

    @if(isset($local) && (!isset($preview) || $preview !== false))
        <span class="text-xs text-gray-500 dark:text-gray-400 my-1 block">Image Preview</span>
        <img src="{{ $local->temporaryUrl() }}" class="w-full object-contain max-h-80 my-2"/>
    @elseif($object?->path)
        <div class="relative">
            <span class="text-xs text-gray-500 dark:text-gray-400 my-1 block">Image Preview</span>
            <img src="{{ asset_cdn($object->path) }}" class="w-full object-contain max-h-80 my-2"/>
            <div class="absolute right-1 top-1 flex space-x-1">
                <a href="{{ asset_cdn($object->path) }}" target="_blank" download="{{ $object->name }}"
                   class="text-right px-2 py-1 rounded shadow bg-orange-600 hover:bg-orange-800 text-white text-xs">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                         stroke="currentColor" class="w-3 h-3 inline-block">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                    </svg>
                    Download
                </a>
                @if(isset($livewireVersion) and $livewireVersion === 2)
                    <button type="button"
                            class="text-right px-2 py-1 rounded shadow bg-red-600 hover:bg-red-800 text-white text-xs"
                            wire:click="$emit('deleteMediaResource', '{{ $field }}', '{{ $resource }}')">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                             stroke="currentColor" class="w-3 h-3 inline-block">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                        </svg>
                        Delete
                    </button>
                @else
                    <button type="button"
                            class="text-right px-2 py-1 rounded shadow bg-red-600 hover:bg-red-800 text-white text-xs"
                            wire:click="$dispatch('deleteMediaResource', ['{{ $field }}', '{{ $resource }}'])">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                             stroke="currentColor" class="w-3 h-3 inline-block">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                        </svg>
                        Delete
                    </button>
                @endif
            </div>
        </div>
    @endif
</div>
