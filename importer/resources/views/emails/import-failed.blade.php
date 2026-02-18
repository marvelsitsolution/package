<x-mail::message>
# Hello

@isset($import->project)
    Import Failed for Project {{ $import->project?->name }}
@else
    Import Failed
@endisset

### Possible Reason

> {{ $error }}

<x-mail::button :url="config('app.url')">
    Dashboard
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
