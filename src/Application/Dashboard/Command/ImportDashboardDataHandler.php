<?php

namespace App\Application\Dashboard\Command;

use App\Application\Shared\Async\DomainEventBus;
use App\Domain\Dashboard\Entity\DashboardRow;
use App\Domain\Dashboard\Event\DashboardRowImported;
use App\Domain\Dashboard\Repository\DashboardRowRepository;

final class ImportDashboardDataHandler
{
    public function __construct(
        private readonly DashboardRowRepository $repository,
        private readonly DomainEventBus $eventBus,
    ) {
    }

    public function __invoke(ImportDashboardDataCommand $command): void
    {
        $now = new \DateTimeImmutable();

        for ($i = 1; $i <= $command->records; $i++) {
            $row = new DashboardRow(
                $i,
                sprintf('Imported Item %d', $i),
                random_int(0, 1000000),
                $now->sub(new \DateInterval('PT' . random_int(0, 86400) . 'S')),
            );

            $this->repository->save($row);

            $this->eventBus->publish(
                new DashboardRowImported($row->getId(), new \DateTimeImmutable())
            );
        }
    }
}

