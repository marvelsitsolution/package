<?php

namespace SaiAshirwadInformatia\Core\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Str;

class Slug implements ValidationRule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message(): string
    {
        return 'The :attribute must be slug formatted.';
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $validSlug = (string)Str::of($value)->slug('-');

        if ($value !== $validSlug) {
            $fail('Failed to validate slug: ' . $value . ' matches to expected value: ' . $validSlug);
        }
    }
}
