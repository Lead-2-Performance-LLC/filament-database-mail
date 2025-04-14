<?php

declare(strict_types=1);

namespace MartinPetricko\FilamentDatabaseMail\Resources\MailTemplateResource\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables\Actions\BulkAction;
use MartinPetricko\FilamentDatabaseMail\FilamentDatabaseMailPlugin;
use MartinPetricko\FilamentDatabaseMail\Resources\MailTemplateResource;
use MartinPetricko\FilamentDatabaseMail\Resources\MailTemplateResource\Actions\Tables\ActivateBulkAction;
use MartinPetricko\FilamentDatabaseMail\Resources\MailTemplateResource\Actions\Tables\DeactivateBulkAction;

class ListMailTemplates extends ListRecords
{
    /** @return class-string<MailTemplateResource> */
    public static function getResource(): string
    {
        return FilamentDatabaseMailPlugin::get()->getMailTemplateResource();
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    protected function configureTableBulkAction(BulkAction $action): void
    {
        parent::configureTableBulkAction($action);

        match (true) {
            $action instanceof ActivateBulkAction => $this->cofigureActivateBulkAction($action),
            $action instanceof DeactivateBulkAction => $this->cofigureDeactivateBulkAction($action),
            default => null,
        };
    }

    protected function cofigureActivateBulkAction(ActivateBulkAction $action): void
    {
        $action->authorize(static::getResource()::canActivateAny());
    }

    protected function cofigureDeactivateBulkAction(DeactivateBulkAction $action): void
    {
        $action->authorize(static::getResource()::canActivateAny());
    }
}
