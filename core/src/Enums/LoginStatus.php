<?php

namespace SaiAshirwadInformatia\Core\Enums;

enum LoginStatus: int
{
    use EnumHelperTrait;

    case Success = 1;
    case Failed = 2;
    case Lockout = 3;
}
