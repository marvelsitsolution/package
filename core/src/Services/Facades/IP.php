<?php

namespace SaiAshirwadInformatia\Core\Services\Facades;

use Illuminate\Support\Facades\Facade;
use SaiAshirwadInformatia\Core\Services\IpService;

/**
 * @method static resolve(): \App\Models\IpAddress
 * @mixin IpService
 */
class IP extends Facade
{
    public static function getFacadeAccessor()
    {
        return 'ip-service';
    }
}
