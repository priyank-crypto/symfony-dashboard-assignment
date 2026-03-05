<?php

namespace App\Application\Dashboard\ReadModel;

final class DashboardRowView
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly int $value,
        public readonly \DateTimeImmutable $createdAt,
    ) {
    }
}

