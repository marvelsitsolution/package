<x-mail::message>
    # Dear {{ $user->name }}

    Your account password has been changed successfully!


    <x-mail::button :url="route('backstage.dashboard')">
        Login to Dashboard
    </x-mail::button>

    Thanks,<br>
    {{ config('app.name') }}
</x-mail::message>
