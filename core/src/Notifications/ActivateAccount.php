<?php

namespace SaiAshirwadInformatia\Core\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use SaiAshirwadInformatia\Core\Services\WatiService;

class ActivateAccount extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(protected array $cc, protected array $bcc = [], protected string $token = '')
    {
        //
    }

    public function via(object $notifiable): array
    {
        return $notifiable->whatsapp_opt_in ? ['mail', WhatsAppChannel::class] : ['mail'];
    }

    public function toMail(object $notifiable): object
    {
        $userWelcomeMail = config('core.mails.account_activation');

        $token = base64_encode(encrypt($this->token));
        return (new $userWelcomeMail($notifiable, $token))
            ->to($notifiable->email)
            ->cc($this->cc)
            ->bcc($this->bcc);
    }

    public function toWhatsApp(object $notifiable): object
    {

    }
}
