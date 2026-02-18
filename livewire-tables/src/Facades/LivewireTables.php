<?php

namespace SaiAshirwadInformatia\LivewireTables\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \SaiAshirwadInformatia\LivewireTables\LivewireTables
 */
class LivewireTables extends Facade
{
    protected static function getFacadeAccessor()
    {
        return \SaiAshirwadInformatia\LivewireTables\LivewireTables::class;
    }
}
