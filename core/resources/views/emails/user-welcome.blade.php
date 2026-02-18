<x-mail::message>
# Hello {{ $user->name }}

Your account has been created for Admin access on {{ config('app.name') }}

Kindly, click on below button to activate your account and create a password for login!

<x-mail::button :url="route('backstage.register.index', $token)">
Activate Account
</x-mail::button>
> Please choose a strong password for your account.

If you did not request this, please ignore this email.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
