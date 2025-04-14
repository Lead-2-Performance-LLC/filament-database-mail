<?php

declare(strict_types=1);

namespace MartinPetricko\FilamentDatabaseMail\Resources\MailTemplateResource\Actions\Tables;

use Filament\Tables\Actions\Action;
use MartinPetricko\FilamentDatabaseMail\Resources\MailTemplateResource\Pages\ViewMailTemplate;
use MartinPetricko\FilamentDatabaseMail\Resources\MailTemplateResource\RelationManagers\ExceptionsRelationManager;
use MartinPetricko\LaravelDatabaseMail\Models\MailTemplate;

class ExceptionsAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'exceptions';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this
            ->label(__('filament-database-mail::filament.resources.mail_templates.actions.tables.exceptions.label'))
            ->icon('heroicon-o-cpu-chip')
            ->color('danger')
            ->visible(fn (MailTemplate $record) => $record->exceptions->isNotEmpty())
            ->badge(fn (MailTemplate $record) => $record->exceptions->count())
            ->badgeColor('danger')
            ->url(fn (MailTemplate $record) => ViewMailTemplate::getUrl([
                'record' => $record,
                'activeRelationManager' => ExceptionsRelationManager::getRelationshipName(),
            ]));
    }
}
