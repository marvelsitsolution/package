<?php

namespace SaiAshirwadInformatia\Core\Listeners;

use Illuminate\Auth\Events\Lockout;
use SaiAshirwadInformatia\Core\Enums\LoginStatus;
use SaiAshirwadInformatia\Core\Models\LoginLog;
use SaiAshirwadInformatia\Core\Services\Facades\IP;
use SaiAshirwadInformatia\Core\Services\Facades\UserAgent;

class LockedOutListener
{
    public function __construct()
    {
        //
    }

    public function handle(Lockout $event)
    {
        $login = new LoginLog();
        $login->email = $event->request->email;
        $login->status = LoginStatus::Lockout;
        $login->ip_address_id = IP::resolve()->id;
        $login->user_agent_id = UserAgent::resolve()?->id;
        $login->save();
    }
}
