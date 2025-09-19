<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class BangladeshPhoneNumber implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Bangladesh phone number validation
        // Local format: 01XXXXXXXXX (11 digits starting with 01)
        // International format: +8801XXXXXXXXX
        if (!preg_match('/^(\+8801[0-9]{9}|01[0-9]{9})$/', $value)) {
            $fail('The :attribute must be a valid Bangladesh phone number (01XXXXXXXXX or +8801XXXXXXXXX).');
        }
    }
}
