<?php

declare(strict_types=1);

namespace MartinPetricko\FilamentDatabaseMail\Resources\MailTemplateResource\Actions;

use Filament\Actions\Action;
use MartinPetricko\LaravelDatabaseMail\Models\MailTemplate;

class DeactivateAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'deactivate';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this
            ->label(__('filament-database-mail::filament.resources.mail_templates.actions.deactivate.label'))
            ->icon('heroicon-o-eye-slash')
            ->color('warning')
            ->visible(fn (MailTemplate $record) => $record->is_active)
            ->action(function (MailTemplate $record) {
                $record->update(['is_active' => false]);
                $this->success();
            })
            ->successNotificationTitle(__('filament-database-mail::filament.resources.mail_templates.actions.deactivate.success_notification_title'));
    }
}
