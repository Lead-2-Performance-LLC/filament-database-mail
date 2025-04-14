<?php

declare(strict_types=1);

namespace MartinPetricko\FilamentDatabaseMail\Forms\Components;

use Closure;
use Filament\Forms\Components\Field;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\App;
use RuntimeException;

class MailBuilder extends Field
{
    protected ?string $metaStatePath = null;

    protected string $mergeTagsStatePath = 'mergeTags';

    protected ?Closure $dehydrateMetaStateUsing = null;

    protected string $view = 'filament-database-mail::forms.components.mail-builder';

    public function getProjectId(): ?string
    {
        $projectId = config('filament-database-mail.unlayer.project_id');
        if (!is_string($projectId)) {
            return null;
        }
        return $projectId;
    }

    public function getLocale(): string
    {
        return App::getLocale();
    }

    public function metaState(mixed $state): static
    {
        $livewire = $this->getLivewire();
        data_set($livewire, $this->getMetaStatePath(), $this->evaluate($state));
        return $this;
    }

    public function getMetaState(): mixed
    {
        $state = data_get($this->getLivewire(), $this->getMetaStatePath());

        if (is_array($state)) {
            return $state;
        }

        if (blank($state)) {
            return null;
        }

        return $state;
    }

    public function metaStatePath(string $path): static
    {
        $this->metaStatePath = $path;
        return $this;
    }

    public function getMetaStatePath(bool $isAbsolute = true): string
    {
        if ($this->metaStatePath === null) {
            throw new RuntimeException('Meta state path is not set.');
        }

        if (!$isAbsolute) {
            return $this->metaStatePath;
        }

        $pathComponents = [];

        if ($containerStatePath = $this->getContainer()->getStatePath()) {
            $pathComponents[] = $containerStatePath;
        }
        $pathComponents[] = $this->metaStatePath;

        return implode('.', $pathComponents);
    }

    public function mergeTagsState(mixed $state): static
    {
        $livewire = $this->getLivewire();
        data_set($livewire, $this->getMergeTagsStatePath(), $this->evaluate($state));
        return $this;
    }

    public function mergeTagsStatePath(string $path): static
    {
        $this->mergeTagsStatePath = $path;
        return $this;
    }

    public function getMergeTagsStatePath(bool $isAbsolute = true): string
    {
        if (!$isAbsolute) {
            return $this->mergeTagsStatePath;
        }

        $pathComponents = [];

        if ($containerStatePath = $this->getContainer()->getStatePath()) {
            $pathComponents[] = $containerStatePath;
        }
        $pathComponents[] = $this->mergeTagsStatePath;

        return implode('.', $pathComponents);
    }

    public function dehydrateMetaStateUsing(?Closure $callback): static
    {
        $this->dehydrateMetaStateUsing = $callback;

        return $this;
    }

    public function getStateToDehydrate(): array
    {
        $state = [
            $this->getStatePath() => $this->getState(),
            $this->getMetaStatePath() => $this->getMetaState(),
        ];

        if ($callback = $this->dehydrateStateUsing) {
            $state[$this->getStatePath()] = $this->evaluate($callback);
        }

        if ($callback = $this->dehydrateMetaStateUsing) {
            $state[$this->getMetaStatePath()] = $this->evaluate($callback, [
                'metaState' => $this->getMetaState(),
            ]);
        }

        return $state;
    }

    public function fillStateWithNull(): void
    {
        parent::fillStateWithNull();

        if (!Arr::has((array)$this->getLivewire(), $this->getMetaStatePath())) {
            $this->metaState(null);
        }

        if (!Arr::has((array)$this->getLivewire(), $this->getMergeTagsStatePath())) {
            $this->mergeTagsState(null);
        }
    }
}
