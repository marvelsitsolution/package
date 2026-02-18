<?php

namespace SaiAshirwadInformatia\Importer\Rules\Imports;

use SaiAshirwadInformatia\Importer\Rules\ColumnValidatorInterface;

class YesOrNoValidator implements ColumnValidatorInterface
{
    public function validate(string $columnHeader, string $value, string $property): ?string
    {
        $value = strtolower($value);
        if (! in_array($value, ['yes', 'no'])) {
            $error = "$columnHeader must be either 'yes' or 'no'";
        }

        return $error ?? null;
    }
}
