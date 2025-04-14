<?php

declare(strict_types=1);

namespace MartinPetricko\FilamentDatabaseMail;

use Closure;
use Filament\Contracts\Plugin;
use Filament\Panel;
use Filament\Support\Concerns\EvaluatesClosures;
use MartinPetricko\FilamentDatabaseMail\Resources\MailTemplateResource;

class FilamentDatabaseMailPlugin implements Plugin
{
    use EvaluatesClosures;

    /** @var class-string<MailTemplateResource> */
    protected string $mailTemplateResource = MailTemplateResource::class;

    protected string|Closure|null $navigationLabel = null;

    protected string|Closure|null $navigationParentItem = null;

    protected string|Closure|null $navigationGroup = null;

    protected string|Closure|null $navigationIcon = null;

    protected int|Closure|null $navigationSort = null;

    public function getId(): string
    {
        return 'filament-database-mail';
    }

    public function register(Panel $panel): void
    {
        $panel->resources([
            $this->getMailTemplateResource(),
        ]);
    }

    public function boot(Panel $panel): void
    {
        //
    }

    /** @param class-string<MailTemplateResource> $mailTemplateResource */
    public function mailTemplateResource(string $mailTemplateResource): static
    {
        $this->mailTemplateResource = $mailTemplateResource;
        return $this;
    }

    /** @return class-string<MailTemplateResource> */
    public function getMailTemplateResource(): string
    {
        return $this->mailTemplateResource;
    }

    public function navigationLabel(string|Closure $navigationLabel): static
    {
        $this->navigationLabel = $navigationLabel;
        return $this;
    }

    public function getNavigationLabel(): ?string
    {
        /** @var string|null $navigationLabel */
        $navigationLabel = $this->evaluate($this->navigationLabel);
        return $navigationLabel;
    }

    public function navigationParentItem(string|Closure $navigationParentItem): static
    {
        $this->navigationParentItem = $navigationParentItem;
        return $this;
    }

    public function getNavigationParentItem(): ?string
    {
        /** @var string|null $navigationParentItem */
        $navigationParentItem = $this->evaluate($this->navigationParentItem);
        return $navigationParentItem;
    }

    public function navigationGroup(string|Closure $navigationGroup): static
    {
        $this->navigationGroup = $navigationGroup;
        return $this;
    }

    public function getNavigationGroup(): ?string
    {
        /** @var string|null $navigationGroup */
        $navigationGroup = $this->evaluate($this->navigationGroup);
        return $navigationGroup;
    }

    public function navigationIcon(string|Closure $navigationIcon): static
    {
        $this->navigationIcon = $navigationIcon;
        return $this;
    }

    public function getNavigationIcon(): ?string
    {
        /** @var string|null $navigationIcon */
        $navigationIcon = $this->evaluate($this->navigationIcon);
        return $navigationIcon;
    }

    public function navigationSort(int|Closure $navigationSort): static
    {
        $this->navigationSort = $navigationSort;
        return $this;
    }

    public function getNavigationSort(): ?int
    {
        /** @var int|null $navigationSort */
        $navigationSort = $this->evaluate($this->navigationSort);
        return $navigationSort;
    }

    public static function make(): static
    {
        /** @var static $instance */
        $instance = app(static::class);
        return $instance;
    }

    public static function get(): static
    {
        /** @var static $plugin */
        $plugin = filament(static::make()->getId());
        return $plugin;
    }
}
