@props(['field', 'label', 'class', 'wire'])

<div class="{!! ($class ?? 'col-span-6 sm:col-span-4') !!}">
    <label class="block font-medium text-sm text-gray-700 dark:text-gray-300" id="{{ str($field)->replace('.', '_') }}">
        {{ $label }}
    </label>

    <input
        {{ !$attributes->has('type') ? 'type="text"' : '' }} @disabled($disabled ?? false) id="{{ str($field)->replace('.', '_') }}"
        {{ $attributes->merge(['class' => 'border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm']) }}
        wire:model{{ isset($wire) ? '.' . $wire : '' }}="{{ $field }}"/>

    @error($field)
    <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
</div>
