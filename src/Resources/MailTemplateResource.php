<?php

declare(strict_types=1);

namespace MartinPetricko\FilamentDatabaseMail\Resources;

use Carbon\CarbonInterval;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Grouping\Group as TableGroup;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use MartinPetricko\FilamentDatabaseMail\Facades\FilamentDatabaseMail;
use MartinPetricko\FilamentDatabaseMail\FilamentDatabaseMailPlugin;
use MartinPetricko\FilamentDatabaseMail\Forms\Components\MailBuilder;
use MartinPetricko\FilamentDatabaseMail\Resources\MailTemplateResource\Actions\Forms\LoadTemplateAction;
use MartinPetricko\FilamentDatabaseMail\Resources\MailTemplateResource\Actions\Tables\ActivateBulkAction;
use MartinPetricko\FilamentDatabaseMail\Resources\MailTemplateResource\Actions\Tables\DeactivateBulkAction;
use MartinPetricko\FilamentDatabaseMail\Resources\MailTemplateResource\Actions\Tables\ExceptionsAction;
use MartinPetricko\FilamentDatabaseMail\Resources\MailTemplateResource\Pages\CreateMailTemplate;
use MartinPetricko\FilamentDatabaseMail\Resources\MailTemplateResource\Pages\EditMailTemplate;
use MartinPetricko\FilamentDatabaseMail\Resources\MailTemplateResource\Pages\ListMailTemplates;
use MartinPetricko\FilamentDatabaseMail\Resources\MailTemplateResource\Pages\ViewMailTemplate;
use MartinPetricko\FilamentDatabaseMail\Resources\MailTemplateResource\RelationManagers\ExceptionsRelationManager;
use MartinPetricko\FilamentDatabaseMail\Rules\DateInterval;
use MartinPetricko\LaravelDatabaseMail\Attachments\Attachment;
use MartinPetricko\LaravelDatabaseMail\Events\Contracts\TriggersDatabaseMail;
use MartinPetricko\LaravelDatabaseMail\Facades\LaravelDatabaseMail;
use MartinPetricko\LaravelDatabaseMail\Models\MailTemplate;
use MartinPetricko\LaravelDatabaseMail\Recipients\Recipient;
use Throwable;

class MailTemplateResource extends Resource
{
    protected static ?string $recordTitleAttribute = 'name';

    public static function getModel(): string
    {
        return static::$model ?? LaravelDatabaseMail::getMailTemplateModel();
    }

    public static function getModelLabel(): string
    {
        return __('filament-database-mail::filament.resources.mail_templates.model_label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('filament-database-mail::filament.resources.mail_templates.plural_model_label');
    }

    public static function getNavigationLabel(): string
    {
        return FilamentDatabaseMailPlugin::get()->getNavigationLabel() ?: parent::getNavigationLabel();
    }

    public static function getNavigationParentItem(): ?string
    {
        return FilamentDatabaseMailPlugin::get()->getNavigationParentItem();
    }

    public static function getNavigationGroup(): ?string
    {
        return FilamentDatabaseMailPlugin::get()->getNavigationGroup();
    }

    public static function getNavigationIcon(): string
    {
        return FilamentDatabaseMailPlugin::get()->getNavigationIcon() ?: 'heroicon-o-envelope';
    }

    public static function getNavigationSort(): ?int
    {
        return FilamentDatabaseMailPlugin::get()->getNavigationSort();
    }

    public static function canActivate(MailTemplate $record): bool
    {
        return static::can('activate', $record);
    }

    public static function canActivateAny(): bool
    {
        return static::can('activateAny');
    }

    /** @return Builder<MailTemplate> */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('exceptions');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make()
                    ->columns([
                        'md' => 3,
                    ])
                    ->schema([
                        Group::make([
                            self::getNameFormField(),
                            self::getEventFormField(),
                            self::getDelayFormField(),
                            self::getIsActiveFormField(),
                        ]),
                        Group::make([
                            self::getRecipientsFormField(),
                        ]),
                        Group::make([
                            self::getAttachmentsFormField(),
                        ]),
                    ]),
                Section::make(__('filament-database-mail::filament.resources.mail_templates.form.sections.mail'))
                    ->headerActions([
                        LoadTemplateAction::make(),
                    ])
                    ->schema([
                        self::getSubjectFormField(),
                        self::getBodyFormField(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->emptyStateHeading(__('filament-database-mail::filament.resources.mail_templates.table.empty_state_heading'))
            ->emptyStateDescription(__('filament-database-mail::filament.resources.mail_templates.table.empty_state_description'))
            ->emptyStateIcon('heroicon-o-envelope-open')
            ->groups([
                TableGroup::make('event')
                    ->label(__('filament-database-mail::filament.resources.mail_templates.table.groups.event'))
                    ->getTitleFromRecordUsing(fn (MailTemplate $record) => $record->event::getName()),
            ])
            ->columns([
                TextColumn::make('name')
                    ->label(__('filament-database-mail::filament.resources.mail_templates.table.columns.name'))
                    ->sortable()
                    ->searchable(),
                TextColumn::make('event')
                    ->label(__('filament-database-mail::filament.resources.mail_templates.table.columns.event'))
                    ->formatStateUsing(fn (string $state) => $state::getName())
                    ->sortable()
                    ->searchable(),
                TextColumn::make('delay')
                    ->label(__('filament-database-mail::filament.resources.mail_templates.table.columns.delay'))
                    ->formatStateUsing(fn (?string $state) => $state !== null ? CarbonInterval::createFromDateString($state)->forHumans(['join' => true]) : null)
                    ->sortable()
                    ->searchable(),
                ToggleColumn::make('is_active')
                    ->label(__('filament-database-mail::filament.resources.mail_templates.table.columns.is_active'))
                    ->sortable()
                    ->disabled(fn (MailTemplate $record) => !static::canActivate($record)),
                TextColumn::make('created_at')
                    ->label(__('filament-database-mail::filament.resources.mail_templates.table.columns.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label(__('filament-database-mail::filament.resources.mail_templates.table.columns.updated_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('event')
                    ->label(__('filament-database-mail::filament.resources.mail_templates.table.filters.event'))
                    ->options(function () {
                        $events = [];
                        foreach (LaravelDatabaseMail::getEvents() as $event) {
                            $events[$event] = $event::getName();
                        }
                        return $events;
                    })
                    ->searchable()
                    ->native(false),
                TernaryFilter::make('is_active')
                    ->label(__('filament-database-mail::filament.resources.mail_templates.table.filters.is_active'))
                    ->native(false),
            ])
            ->actions([
                ExceptionsAction::make(),
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    ActivateBulkAction::make(),
                    DeactivateBulkAction::make(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            ExceptionsRelationManager::getRelationshipName() => ExceptionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMailTemplates::route('/'),
            'create' => CreateMailTemplate::route('/create'),
            'view' => ViewMailTemplate::route('/{record}'),
            'edit' => EditMailTemplate::route('/{record}/edit'),
        ];
    }

    public static function getNameFormField(): Field
    {
        return TextInput::make('name')
            ->label(__('filament-database-mail::filament.resources.mail_templates.form.fields.name'))
            ->helperText(__('filament-database-mail::filament.resources.mail_templates.form.fields.name:helper_text'))
            ->required();
    }

    public static function getEventFormField(): Field
    {
        return Select::make('event')
            ->label(__('filament-database-mail::filament.resources.mail_templates.form.fields.event'))
            ->helperText(fn (?string $state) => $state !== null ? $state::getDescription() : null)
            ->options(function () {
                $events = [];
                foreach (LaravelDatabaseMail::getEvents() as $event) {
                    $events[$event] = $event::getName();
                }
                return $events;
            })
            ->afterStateHydrated(function (Set $set, ?string $state) {
                /** @var ?class-string<TriggersDatabaseMail> $state */
                if ($state === null) {
                    return;
                }
                $set('mergeTags', FilamentDatabaseMail::getEventMergeTags($state));
            })
            ->afterStateUpdated(function (Set $set, ?string $state) {
                /** @var ?class-string<TriggersDatabaseMail> $state */
                if ($state === null) {
                    return;
                }
                $set('mergeTags', FilamentDatabaseMail::getEventMergeTags($state));
            })
            ->native(false)
            ->searchable()
            ->required()
            ->live();
    }

    public static function getDelayFormField(): Field
    {
        return TextInput::make('delay')
            ->label(__('filament-database-mail::filament.resources.mail_templates.form.fields.delay'))
            ->placeholder(__('filament-database-mail::filament.resources.mail_templates.form.fields.delay:placeholder'))
            ->helperText(function (?string $state) {
                try {
                    return __('filament-database-mail::filament.resources.mail_templates.form.fields.delay:helper_text', [
                        'interval' => CarbonInterval::createFromDateString($state ?: '')->forHumans(['join' => true]),
                    ]);
                } catch (Throwable) {
                    //
                }

                return __('filament-database-mail::filament.resources.mail_templates.form.fields.delay:helper_text:empty');
            })
            ->rule(new DateInterval())
            ->live(onBlur: true);
    }

    public static function getIsActiveFormField(): Field
    {
        return Hidden::make('is_active')
            ->default(false);
    }

    public static function getRecipientsFormField(): Field
    {
        return CheckboxList::make('recipients')
            ->label(__('filament-database-mail::filament.resources.mail_templates.form.fields.recipients'))
            ->helperText(
                fn (CheckboxList $component): string => $component->getOptions() === []
                    ? __('filament-database-mail::filament.resources.mail_templates.form.fields.recipients:helper_text:empty')
                    : __('filament-database-mail::filament.resources.mail_templates.form.fields.recipients:helper_text'),
            )
            ->options(function (Get $get) {
                /** @var ?class-string<TriggersDatabaseMail> $event */
                $event = $get('event');
                if ($event === null) {
                    return [];
                }
                return array_map(static fn (Recipient $recipient) => $recipient->getName(), $event::getRecipients());
            })
            ->required();
    }

    public static function getAttachmentsFormField(): Field
    {
        return CheckboxList::make('attachments')
            ->label(__('filament-database-mail::filament.resources.mail_templates.form.fields.attachments'))
            ->helperText(
                fn (CheckboxList $component): string => $component->getOptions() === []
                    ? __('filament-database-mail::filament.resources.mail_templates.form.fields.attachments:helper_text:empty')
                    : __('filament-database-mail::filament.resources.mail_templates.form.fields.attachments:helper_text'),
            )
            ->options(function (Get $get) {
                /** @var ?class-string<TriggersDatabaseMail> $event */
                $event = $get('event');
                if ($event === null) {
                    return [];
                }
                return array_map(static fn (Attachment $attachment) => $attachment->getName(), $event::getAttachments());
            });
    }

    public static function getSubjectFormField(): Field
    {
        return TextInput::make('subject')
            ->label(__('filament-database-mail::filament.resources.mail_templates.form.fields.subject'))
            ->required();
    }

    public static function getBodyFormField(): Field
    {
        return MailBuilder::make('body')
            ->label(__('filament-database-mail::filament.resources.mail_templates.form.fields.body'))
            ->helperText(fn (string $operation) => in_array($operation, ['create', 'edit']) ? __('filament-database-mail::filament.resources.mail_templates.form.fields.body:helper_text') : null)
            ->hiddenLabel()
            ->metaStatePath('meta');
    }
}
