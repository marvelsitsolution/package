<?php

namespace SaiAshirwadInformatia\Importer\Rules\Imports;

use SaiAshirwadInformatia\Importer\Rules\ColumnValidatorInterface;

class UniqueValidator implements ColumnValidatorInterface
{
    public function __construct(private array &$existing)
    {
    }

    public function validate(string $columnHeader, string $value, string $property): ?string
    {
        if (! empty($value) && in_array($value, $this->existing, false)) {
            $error = "$columnHeader must be unique for the campaign";
        }

        return $error ?? null;
    }
}
