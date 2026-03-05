<?php

namespace App\Application\Shared\Async;

use App\Domain\Shared\Event\DomainEvent;

interface DomainEventBus
{
    public function publish(DomainEvent $event): void;
}

