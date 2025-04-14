<?php

declare(strict_types=1);

namespace MartinPetricko\FilamentDatabaseMail\Resources\MailTemplateResource\Actions\Tables;

use Filament\Tables\Actions\BulkAction;
use Illuminate\Database\Eloquent\Collection;
use MartinPetricko\LaravelDatabaseMail\Facades\LaravelDatabaseMail;

class DeactivateBulkAction extends BulkAction
{
    public static function getDefaultName(): ?string
    {
        return 'deactivate_bulk';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this
            ->label(__('filament-database-mail::filament.resources.mail_templates.actions.tables.deactivate_bulk.label'))
            ->icon('heroicon-o-eye-slash')
            ->requiresConfirmation()
            ->modalIcon('heroicon-o-eye-slash')
            ->color('warning')
            ->action(function (Collection $records) {
                LaravelDatabaseMail::getMailTemplateModel()::whereIn('id', $records->pluck('id'))->update(['is_active' => false]);
                $this->success();
            })
            ->successNotificationTitle(__('filament-database-mail::filament.resources.mail_templates.actions.tables.deactivate_bulk.success_notification_title'));
    }
}
