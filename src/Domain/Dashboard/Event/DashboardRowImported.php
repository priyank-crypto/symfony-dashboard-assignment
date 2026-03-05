<?php

namespace App\Domain\Dashboard\Event;

use App\Domain\Shared\Event\DomainEvent;

final class DashboardRowImported implements DomainEvent
{
    public function __construct(
        private readonly int $rowId,
        private readonly \DateTimeImmutable $occurredAt,
    ) {
    }

    public function rowId(): int
    {
        return $this->rowId;
    }

    public function occurredAt(): \DateTimeImmutable
    {
        return $this->occurredAt;
    }
}

