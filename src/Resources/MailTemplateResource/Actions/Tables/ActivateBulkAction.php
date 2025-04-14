<?php

declare(strict_types=1);

namespace MartinPetricko\FilamentDatabaseMail\Resources\MailTemplateResource\Actions\Tables;

use Filament\Tables\Actions\BulkAction;
use Illuminate\Database\Eloquent\Collection;
use MartinPetricko\LaravelDatabaseMail\Facades\LaravelDatabaseMail;

class ActivateBulkAction extends BulkAction
{
    public static function getDefaultName(): ?string
    {
        return 'activate_bulk';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this
            ->label(__('filament-database-mail::filament.resources.mail_templates.actions.tables.activate_bulk.label'))
            ->icon('heroicon-o-eye')
            ->color('success')
            ->requiresConfirmation()
            ->modalIcon('heroicon-o-eye')
            ->action(function (Collection $records) {
                LaravelDatabaseMail::getMailTemplateModel()::whereIn('id', $records->pluck('id'))->update(['is_active' => true]);
                $this->success();
            })
            ->successNotificationTitle(__('filament-database-mail::filament.resources.mail_templates.actions.tables.activate_bulk.success_notification_title'));
    }
}
