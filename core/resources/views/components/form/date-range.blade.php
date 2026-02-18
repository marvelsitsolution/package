<div
    @if($attributes->wire('model'))
        wire:ignore
    @endif
>
    <div
        @if(isset($attributes['wire:model']))
            x-data="{ selectedDate_{{ $attributes['id'] }}: @entangle($attributes->wire('model')) }"
        @elseif(isset($attributes['wire:model.defer']))
            x-data="{ selectedDate_{{ $attributes['id'] }}: @entangle($attributes->wire('model')).defer }"
        @elseif(isset($attributes['wire:model.live']))
            x-data="{ selectedDate_{{ $attributes['id'] }}: @entangle($attributes->wire('model')).live }"
        @elseif(isset($attributes['wire:model.blur']))
            x-data="{ selectedDate_{{ $attributes['id'] }}: @entangle($attributes->wire('model')).blur }"
        @elseif(isset($attributes['wire:model.live.debounce']))
            x-data="{ selectedDate_{{ $attributes['id'] }}: @entangle($attributes->wire('model')).debounce }"
        @elseif(isset($attributes['wire:model.debounce.1000ms']))
            x-data="{ selectedDate_{{ $attributes['id'] }}: @entangle($attributes->wire('model')).debounce }"
        @else
            x-data="{ selectedDate_{{ $attributes['id'] }}: '{{ $attributes['value'] ?? '' }}'}"
        @endif
        x-init="() => {
        var element = document.getElementById('{{ $attributes['id'] }}');
        flatpickr(element, {
            mode: 'range',
            altInput: true,
            altFormat: 'd/m/Y',
            dateFormat: 'Y-m-d',
            maxDate: 'today',
            disableMobile: true,
            allowInvalidPreload: true,
            defaultDate: '{{ $attributes['value'] ?? '' }}'
        })
    }"
    >
        <input id="{{ $attributes['id'] }}" x-model="selectedDate_{{ $attributes['id'] }}"
               @isset($attributes['readonly']) readonly @endisset type="text"
            {{ $attributes->merge(['class' => 'border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm'])->except(['type']) }} />
    </div>
</div>
