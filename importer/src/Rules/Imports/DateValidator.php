<?php

namespace SaiAshirwadInformatia\Importer\Rules\Imports;

use Illuminate\Support\Carbon;
use SaiAshirwadInformatia\Importer\Rules\ColumnValidatorInterface;

class DateValidator implements ColumnValidatorInterface
{

    public function __construct(private array $format = ['Y-m-d H:i:s'])
    {
        if (count($this->format) === 0) {
            $this->format = ['Y-m-d H:i:s'];
        }
    }

    public function validate(string $columnHeader, string $value, string $property): ?string
    {
        if (!empty($value)) {
            $valid = false;
            foreach ($this->format as $format) {
                try {
                    $d = Carbon::createFromFormat($format, $value);
                    $valid = $d && $d->format($format) === $value;
                    if ($valid) {
                        break;
                    }
                } catch (\InvalidArgumentException $exception) {
                    $valid = false;
                }
            }
            if (!$valid) {
                $error = "$columnHeader must be a date in the following format: " . implode(', ', $this->format);
                $error .= " (eg: " . collect($this->format)->map(fn($f) => Carbon::now()->format($f))->implode(', ') . ")";
            }
        }

        return $error ?? null;
    }
}
