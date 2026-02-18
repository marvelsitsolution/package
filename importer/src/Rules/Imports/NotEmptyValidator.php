<?php

namespace SaiAshirwadInformatia\Importer\Rules\Imports;

use SaiAshirwadInformatia\Importer\Rules\ColumnValidatorInterface;

class NotEmptyValidator implements ColumnValidatorInterface
{
    public function validate(string $columnHeader, string $value, string $property): ?string
    {
        if (empty($value) && ! is_numeric($value)) {
            $error = "$columnHeader must not be empty";
        }

        return $error ?? null;
    }
}
