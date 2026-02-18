<?php

namespace SaiAshirwadInformatia\Importer\Rules\Imports;

use SaiAshirwadInformatia\Importer\Rules\ColumnValidatorInterface;

class OneOfTheFollowingValidator implements ColumnValidatorInterface
{
    public function __construct(private array &$availableValues)
    {
        //
    }

    public function validate(string $columnHeader, string $value, string $property): ?string
    {
        if (! in_array($value, $this->availableValues, false)) {
            $implodedAvailableValues = implode(',', $this->availableValues);

            $error = "$columnHeader must be one of the following: $implodedAvailableValues";
        }

        return $error ?? null;
    }
}
