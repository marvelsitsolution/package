<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-gray-800 leading-tight">
            {{ __('Create Mime') }}
        </h2>
    </x-slot>

    <div class="py-4">
        <div class="w-full mx-auto sm:px-6 lg:px-8">
            @livewire('core::backstage.mime.mime-form', compact('mime'))
        </div>
    </div>
</x-app-layout>
