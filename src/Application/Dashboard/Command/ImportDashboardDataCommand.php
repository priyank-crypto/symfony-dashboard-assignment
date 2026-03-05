<?php

namespace App\Application\Dashboard\Command;

final class ImportDashboardDataCommand
{
    public function __construct(
        public readonly int $records = 120000,
    ) {
        if ($this->records < 1) {
            throw new \InvalidArgumentException('Records must be >= 1');
        }
    }
}

