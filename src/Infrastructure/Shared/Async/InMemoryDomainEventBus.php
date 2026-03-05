<?php

namespace App\Infrastructure\Shared\Async;

use App\Application\Shared\Async\DomainEventBus;
use App\Domain\Shared\Event\DomainEvent;

final class InMemoryDomainEventBus implements DomainEventBus
{
    /**
     * @var DomainEvent[]
     */
    private array $queue = [];

    public function publish(DomainEvent $event): void
    {
        $this->queue[] = $event;
    }

    /**
     * Simulate asynchronous processing by draining events later.
     *
     * @param callable(DomainEvent):void $listener
     */
    public function drain(callable $listener): void
    {
        while ($event = \array_shift($this->queue)) {
            $listener($event);
        }
    }

    public function pendingCount(): int
    {
        return \count($this->queue);
    }
}

