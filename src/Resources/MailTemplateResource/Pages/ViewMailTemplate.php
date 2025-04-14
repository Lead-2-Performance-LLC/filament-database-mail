<?php

declare(strict_types=1);

namespace MartinPetricko\FilamentDatabaseMail\Resources\MailTemplateResource\Pages;

use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use MartinPetricko\FilamentDatabaseMail\FilamentDatabaseMailPlugin;
use MartinPetricko\FilamentDatabaseMail\Resources\MailTemplateResource;
use MartinPetricko\FilamentDatabaseMail\Resources\MailTemplateResource\Actions\ActivateAction;
use MartinPetricko\FilamentDatabaseMail\Resources\MailTemplateResource\Actions\DeactivateAction;
use MartinPetricko\LaravelDatabaseMail\Models\MailTemplate;

class ViewMailTemplate extends ViewRecord
{
    /** @return class-string<MailTemplateResource> */
    public static function getResource(): string
    {
        return FilamentDatabaseMailPlugin::get()->getMailTemplateResource();
    }

    public function hasCombinedRelationManagerTabsWithContent(): bool
    {
        return true;
    }

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
            ActivateAction::make(),
            DeactivateAction::make(),
        ];
    }

    protected function configureAction(Action $action): void
    {
        parent::configureAction($action);

        match (true) {
            $action instanceof ActivateAction => $this->configureActivateAction($action),
            $action instanceof DeactivateAction => $this->configureDeactivateAction($action),
            default => null,
        };
    }

    protected function configureActivateAction(ActivateAction $action): void
    {
        /** @var MailTemplate $record */
        $record = $this->getRecord();

        $action->authorize(static::getResource()::canActivate($record));
    }

    protected function configureDeactivateAction(DeactivateAction $action): void
    {
        /** @var MailTemplate $record */
        $record = $this->getRecord();

        $action->authorize(static::getResource()::canActivate($record));
    }
}
