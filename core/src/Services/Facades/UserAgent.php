<?php

namespace SaiAshirwadInformatia\Core\Services\Facades;

use Illuminate\Support\Facades\Facade;
use SaiAshirwadInformatia\Core\Services\UserAgentService;

/**
 * @method static resolve(): \App\Models\UserAgent
 * @mixin UserAgentService
 */
class UserAgent extends Facade
{
    public static function getFacadeAccessor()
    {
        return 'user-agent-service';
    }
}
