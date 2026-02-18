<?php

namespace SaiAshirwadInformatia\Core\Listeners;

use Illuminate\Auth\Events\Failed;
use SaiAshirwadInformatia\Core\Enums\LoginStatus;
use SaiAshirwadInformatia\Core\Models\LoginLog;
use SaiAshirwadInformatia\Core\Services\Facades\UserAgent;
use SaiAshirwadInformatia\Core\Services\Facades\IP;

class FailedLoginListener
{
    public function __construct()
    {
        //
    }

    public function handle(Failed $event)
    {
        $login = new LoginLog();
        $login->email = $event->credentials['email'];
        $login->status = LoginStatus::Failed;
        $login->ip_address_id = IP::resolve()->id;
        $login->user_agent_id = UserAgent::resolve()?->id;
        $login->save();
    }
}
