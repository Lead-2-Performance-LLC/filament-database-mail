<?php

declare(strict_types=1);

namespace MartinPetricko\FilamentDatabaseMail\Resources\MailTemplateResource\Actions\Forms;

use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Support\Enums\MaxWidth;
use MartinPetricko\FilamentDatabaseMail\Services\Unlayer\Template;
use MartinPetricko\FilamentDatabaseMail\Services\Unlayer\UnlayerClient;
use MartinPetricko\LaravelDatabaseMail\Facades\LaravelDatabaseMail;

class LoadTemplateAction extends Action
{
    protected string $subjectStatePath = 'subject';

    protected string $metaStatePath = 'meta';

    public static function getDefaultName(): ?string
    {
        return 'load_template';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this
            ->label(__('filament-database-mail::filament.resources.mail_templates.actions.forms.load_template.label'))
            ->icon('heroicon-o-inbox-arrow-down')
            ->modalWidth(MaxWidth::Medium)
            ->visible(fn (string $operation) =>  in_array($operation, ['create', 'edit']))
            ->form([
                self::getSourceFormField(),
                self::getMailLayoutIdFormField(),
                self::getUnlayerTemplateIdFormField(),
            ])
            ->action(function (UnlayerClient $unlayerClient, Set $set, array $data) {
                if ($data['source'] === 'local') {
                    $template = LaravelDatabaseMail::getMailTemplateModel()::where('id', $data['mail_layout_id'])->first();
                    if ($template === null) {
                        return;
                    }

                    $set($this->subjectStatePath, $template->subject);
                    $set($this->metaStatePath, $template->meta);
                } elseif ($data['source'] === 'unlayer') {
                    $unlayerTemplateId = $data['unlayer_template_id'];
                    if (!is_string($unlayerTemplateId)) {
                        return;
                    }

                    $template = $unlayerClient->getTemplate($unlayerTemplateId);
                    if ($template?->getDesign() === null) {
                        return;
                    }

                    $set($this->metaStatePath, $template->getDesign());
                }

                $this->success();
            })
            ->successNotificationTitle(__('filament-database-mail::filament.resources.mail_templates.actions.forms.load_template.success_notification_title'));
    }

    public function subjectStatePath(string $path): static
    {
        $this->subjectStatePath = $path;
        return $this;
    }

    public function metaStatePath(string $path): static
    {
        $this->metaStatePath = $path;
        return $this;
    }

    public static function getSourceFormField(): Field
    {
        return Radio::make('source')
            ->label(__('filament-database-mail::filament.resources.mail_templates.actions.forms.load_template.form.fields.source'))
            ->default('local')
            ->options([
                'local' => __('filament-database-mail::filament.resources.mail_templates.actions.forms.load_template.form.fields.source:local:label'),
                'unlayer' => __('filament-database-mail::filament.resources.mail_templates.actions.forms.load_template.form.fields.source:unlayer:label'),
            ])
            ->descriptions([
                'local' => __('filament-database-mail::filament.resources.mail_templates.actions.forms.load_template.form.fields.source:local:description'),
                'unlayer' => __('filament-database-mail::filament.resources.mail_templates.actions.forms.load_template.form.fields.source:unlayer:description'),
            ])
            ->disableOptionWhen(function (string $value) {
                if ($value !== 'unlayer') {
                    return false;
                }

                return empty(config('filament-database-mail.unlayer.api_key'));
            })
            ->live();
    }

    public static function getMailLayoutIdFormField(): Field
    {
        return Select::make('mail_layout_id')
            ->label(__('filament-database-mail::filament.resources.mail_templates.actions.forms.load_template.form.fields.mail_layout_id'))
            ->options(LaravelDatabaseMail::getMailTemplateModel()::pluck('name', 'id'))
            ->visible(fn (Get $get): bool => $get('source') === 'local')
            ->native(false)
            ->searchable()
            ->required();
    }

    public static function getUnlayerTemplateIdFormField(): Field
    {
        return Select::make('unlayer_template_id')
            ->label(__('filament-database-mail::filament.resources.mail_templates.actions.forms.load_template.form.fields.unlayer_template_id'))
            ->options(fn (UnlayerClient $unlayerClient) => array_map(static function (Template $template) {
                return $template->getName();
            }, $unlayerClient->getTemplates()))
            ->visible(fn (Get $get): bool => $get('source') === 'unlayer')
            ->native(false)
            ->required();
    }
}
