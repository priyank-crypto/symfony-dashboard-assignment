<?php

namespace App\Infrastructure\Dashboard\Persistence;

use App\Domain\Dashboard\Entity\DashboardRow;
use App\Domain\Dashboard\Repository\DashboardRowRepository;

final class InMemoryDashboardRowRepository implements DashboardRowRepository
{
    /**
     * @var DashboardRow[]
     */
    private array $rows = [];

    public function __construct(int $records = 120000)
    {
        $now = new \DateTimeImmutable();

        for ($i = 1; $i <= $records; $i++) {
            $this->rows[] = new DashboardRow(
                $i,
                sprintf('Item %d', $i),
                random_int(0, 1000000),
                $now->sub(new \DateInterval('PT' . random_int(0, 86400) . 'S')),
            );
        }
    }

    public function save(DashboardRow $row): void
    {
        $this->rows[$row->getId()] = $row;
    }

    public function findPage(int $offset, int $limit, ?string $orderBy = null, string $direction = 'asc'): array
    {
        $rows = $this->rows;

        if ($orderBy !== null) {
            usort($rows, function (DashboardRow $a, DashboardRow $b) use ($orderBy, $direction): int {
                $multiplier = strtolower($direction) === 'desc' ? -1 : 1;

                return match ($orderBy) {
                    'id' => $multiplier * ($a->getId() <=> $b->getId()),
                    'name' => $multiplier * strcmp($a->getName(), $b->getName()),
                    'value' => $multiplier * ($a->getValue() <=> $b->getValue()),
                    'createdAt' => $multiplier * ($a->getCreatedAt() <=> $b->getCreatedAt()),
                    default => 0,
                };
            });
        }

        return \array_slice($rows, $offset, $limit);
    }

    public function count(): int
    {
        return \count($this->rows);
    }
}

