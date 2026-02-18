<x-mail::message>
# Hello,

Your request for {{ $title }} export is ready for {{ config('app.name') }} with {{ $count }} records.

Please use the link below to download it.

<x-mail::button :url="$signedUrl">
    Download Now
</x-mail::button>

Have a great day,

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>