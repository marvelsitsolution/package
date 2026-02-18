<?php

namespace SaiAshirwadInformatia\Importer\Enums;

use SaiAshirwadInformatia\Core\Enums\EnumHelperTrait;

enum ImportStatus: int
{
    use EnumHelperTrait;
    case Pending = 0;
    case Started = 1;
    case Completed = 2;
    case Failed = 3;
}
