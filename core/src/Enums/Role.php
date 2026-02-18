<?php

namespace SaiAshirwadInformatia\Core\Enums;
enum Role : int
{
    use EnumHelperTrait;
    case Super_admin = 1;
    case Admin = 2;
    case Download = 3;
    case Readonly = 4;

}
