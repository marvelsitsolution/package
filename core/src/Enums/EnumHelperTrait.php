<?php

namespace SaiAshirwadInformatia\Core\Enums;

trait EnumHelperTrait
{
    public function display(): string
    {
        return str($this->name)
            ->headline()
            ->toString();
    }

    public static function toArray(): array
    {
        $data = [];
        foreach (self::cases() as $enum) {
            $data[$enum->value] = $enum->display();
        }

        return $data;
    }
}
