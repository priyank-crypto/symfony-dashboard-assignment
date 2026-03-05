<?php

namespace App\Domain\Shared\Event;

interface DomainEvent
{
    public function occurredAt(): \DateTimeImmutable;
}

