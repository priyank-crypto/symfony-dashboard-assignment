<?php

namespace App\Application\Dashboard\Query;

final class GetDashboardPageQuery
{
    public function __construct(
        public readonly int $page,
        public readonly int $pageSize,
        public readonly ?string $orderBy = null,
        public readonly string $direction = 'asc',
    ) {
        if ($this->page < 1) {
            throw new \InvalidArgumentException('Page must be >= 1');
        }

        if ($this->pageSize < 1) {
            throw new \InvalidArgumentException('Page size must be >= 1');
        }
    }
}

