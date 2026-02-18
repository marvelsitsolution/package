<?php

namespace SaiAshirwadInformatia\Importer\Rules\Imports;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use SaiAshirwadInformatia\Importer\Rules\ColumnValidatorInterface;

class EmailValidator implements ColumnValidatorInterface
{
    private string $formattedExample;

    public function __construct()
    {
    }

    public function validate(string $columnHeader, string $value, string $property): ?string
    {
        if (! empty($value)) {
            try {
                Validator::validate(
                    ['email' => $value],
                    ['email' => 'email:rfc,dns'],
                    ['email' => "$columnHeader must be a valid email address"]
                );
            } catch (ValidationException $exception) {
                $valid = false;
            }
            if (! $valid) {
                $error = "$columnHeader must be a valid email address";
            }
        }

        return $error ?? null;
    }
}
