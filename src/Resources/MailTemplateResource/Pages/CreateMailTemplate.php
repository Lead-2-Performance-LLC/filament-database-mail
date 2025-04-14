<?php

declare(strict_types=1);

namespace MartinPetricko\FilamentDatabaseMail\Resources\MailTemplateResource\Pages;

use Filament\Resources\Pages\CreateRecord;
use MartinPetricko\FilamentDatabaseMail\FilamentDatabaseMailPlugin;
use MartinPetricko\FilamentDatabaseMail\Resources\MailTemplateResource;

class CreateMailTemplate extends CreateRecord
{
    /** @return class-string<MailTemplateResource> */
    public static function getResource(): string
    {
        return FilamentDatabaseMailPlugin::get()->getMailTemplateResource();
    }
}
