<?php

declare(strict_types=1);

namespace MartinPetricko\FilamentDatabaseMail\Services\Unlayer;

readonly class Template
{
    /**
     * @param array<mixed>|null $design
     */
    public function __construct(
        private int $id,
        private string $name,
        private ?array $design,
        private string $displayMode,
        private string $createdAt,
        private string $updatedAt
    ) {
        //
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @return array<mixed>|null
     */
    public function getDesign(): ?array
    {
        return $this->design;
    }

    public function getDisplayMode(): string
    {
        return $this->displayMode;
    }

    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): string
    {
        return $this->updatedAt;
    }
}
