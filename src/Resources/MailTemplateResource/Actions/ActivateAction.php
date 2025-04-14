<?php

declare(strict_types=1);

namespace MartinPetricko\FilamentDatabaseMail\Resources\MailTemplateResource\Actions;

use Filament\Actions\Action;
use MartinPetricko\LaravelDatabaseMail\Models\MailTemplate;

class ActivateAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'activate';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this
            ->label(__('filament-database-mail::filament.resources.mail_templates.actions.activate.label'))
            ->icon('heroicon-o-eye')
            ->color('success')
            ->visible(fn (MailTemplate $record) => !$record->is_active)
            ->action(function (MailTemplate $record) {
                $record->update(['is_active' => true]);
                $this->success();
            })
            ->successNotificationTitle(__('filament-database-mail::filament.resources.mail_templates.actions.activate.success_notification_title'));
    }
}
