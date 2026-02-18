<?php

namespace SaiAshirwadInformatia\Core\Enums;

use SaiAshirwadInformatia\Core\Enums\EnumHelperTrait;

enum ReportingColumns: string
{
    use EnumHelperTrait;

    case Area = 'area';
    case State = 'state';
    case Region = 'region';
    case Hq = 'hq';
    case Zone = 'zone';
}
