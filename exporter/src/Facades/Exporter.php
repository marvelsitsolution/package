<?php

namespace SaiAshirwadInformatia\Exporter\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \SaiAshirwadInformatia\Exporter\Exporter
 */
class Exporter extends Facade
{
    protected static function getFacadeAccessor()
    {
        return \SaiAshirwadInformatia\Exporter\Exporter::class;
    }
}
