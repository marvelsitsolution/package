<?php

namespace SaiAshirwadInformatia\Core\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \SaiAshirwadInformatia\Core\Core
 */
class Core extends Facade
{
    protected static function getFacadeAccessor()
    {
        return \SaiAshirwadInformatia\Core\Core::class;
    }
}
