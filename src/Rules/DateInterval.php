<?php

declare(strict_types=1);

namespace MartinPetricko\FilamentDatabaseMail\Rules;

use Carbon\CarbonInterval;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use InvalidArgumentException;
use Throwable;

class DateInterval implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        try {
            if (!is_string($value)) {
                throw new InvalidArgumentException('Value must be a string');
            }
            CarbonInterval::createFromDateString($value);
        } catch (Throwable) {
            $fail('filament-database-mail::filament.rules.date_interval')->translate();
        }
    }
}
