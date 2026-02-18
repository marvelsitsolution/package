<?php

namespace SaiAshirwadInformatia\Core\Listeners;

use Illuminate\Auth\Events\Login;
use SaiAshirwadInformatia\Core\Enums\LoginStatus;
use SaiAshirwadInformatia\Core\Models\LoginLog;
use SaiAshirwadInformatia\Core\Services\Facades\IP;
use SaiAshirwadInformatia\Core\Services\Facades\UserAgent;

class SuccessfullyLoggedInListener
{
    public function __construct()
    {
        //
    }

    public function handle(Login $event)
    {
        /** @var \App\Models\User $user */
        $user = $event->user;
        $login = new LoginLog();
        $login->user_id = $user->id;
        $login->ip_address_id = IP::resolve()->id;
        $login->user_agent_id = UserAgent::resolve()?->id;
        $login->email = $user->email;
        $login->status = LoginStatus::Success;
        $login->save();
    }
}
