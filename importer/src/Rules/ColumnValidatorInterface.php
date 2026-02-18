<?php

namespace SaiAshirwadInformatia\Importer\Rules;

interface ColumnValidatorInterface
{
    public function validate(string $columnHeader, string $value, string $property): ?string;
}
