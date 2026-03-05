<?php

namespace App\Domain\Dashboard\Entity;

final class DashboardRow
{
    public function __construct(
        private readonly int $id,
        private readonly string $name,
        private readonly int $value,
        private readonly \DateTimeImmutable $createdAt,
    ) {
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getValue(): int
    {
        return $this->value;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
}

