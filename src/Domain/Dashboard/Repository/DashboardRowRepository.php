<?php

namespace App\Domain\Dashboard\Repository;

use App\Domain\Dashboard\Entity\DashboardRow;

interface DashboardRowRepository
{
    public function save(DashboardRow $row): void;

    /**
     * @return DashboardRow[]
     */
    public function findPage(int $offset, int $limit, ?string $orderBy = null, string $direction = 'asc'): array;

    public function count(): int;
}

