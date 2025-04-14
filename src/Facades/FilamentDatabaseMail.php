<?php

declare(strict_types=1);

namespace MartinPetricko\FilamentDatabaseMail\Facades;

use Illuminate\Support\Facades\Facade;

/** @see \MartinPetricko\FilamentDatabaseMail\FilamentDatabaseMail */
class FilamentDatabaseMail extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \MartinPetricko\FilamentDatabaseMail\FilamentDatabaseMail::class;
    }
}
