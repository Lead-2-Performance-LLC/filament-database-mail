<?php

declare(strict_types=1);

namespace MartinPetricko\FilamentDatabaseMail\Resources\MailTemplateResource\RelationManagers;

use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use MartinPetricko\LaravelDatabaseMail\Models\MailTemplate;

class ExceptionsRelationManager extends RelationManager
{
    protected static string $relationship = 'exceptions';

    protected static ?string $icon = 'heroicon-o-cpu-chip';

    protected static ?string $badgeColor = 'danger';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('filament-database-mail::filament.resources.mail_templates.relation_managers.exceptions.title');
    }

    /**
     * @param MailTemplate $ownerRecord
     */
    public static function getBadge(Model $ownerRecord, string $pageClass): string
    {
        return (string)$ownerRecord->exceptions->count();
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make(__('filament-database-mail::filament.resources.mail_templates.relation_managers.exceptions.infolist.sections.message'))
                    ->schema([
                        TextEntry::make('message')
                            ->hiddenLabel(),
                    ]),
                Section::make(__('filament-database-mail::filament.resources.mail_templates.relation_managers.exceptions.infolist.sections.preview'))
                    ->schema([
                        ViewEntry::make('preview')
                            ->hiddenLabel()
                            ->view('filament-database-mail::infolists.components.exception'),
                    ]),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('message')
                    ->label(__('filament-database-mail::filament.resources.mail_templates.relation_managers.exceptions.table.columns.message'))
                    ->limit(),
                TextColumn::make('created_at')
                    ->label(__('filament-database-mail::filament.resources.mail_templates.relation_managers.exceptions.table.columns.created_at'))
                    ->dateTime()
                    ->sortable(),
            ])
            ->actions([
                ViewAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
