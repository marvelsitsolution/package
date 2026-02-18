<x-mail::message>
# Dear Team

The database backup is now ready for {{ config('app.name') }}!

You can download the backup from the link below,

<x-mail::button :url="route('backstage.download.backup', ['path' => base64_encode($path)])">
    Download
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
