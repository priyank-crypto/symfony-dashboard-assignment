<?php

namespace App\Tests\Infrastructure\Dashboard;

use App\Infrastructure\Dashboard\Persistence\InMemoryDashboardRowRepository;
use PHPUnit\Framework\TestCase;

final class InMemoryDashboardRowRepositoryTest extends TestCase
{
    public function testInitializesWithMoreThanOneHundredThousandRecords(): void
    {
        $repository = new InMemoryDashboardRowRepository(120000);

        self::assertGreaterThanOrEqual(100000, $repository->count());
    }

    public function testPagingReturnsRequestedNumberOfRows(): void
    {
        $repository = new InMemoryDashboardRowRepository(1000);

        $page = $repository->findPage(100, 50, 'id', 'asc');

        self::assertCount(50, $page);
    }
}

