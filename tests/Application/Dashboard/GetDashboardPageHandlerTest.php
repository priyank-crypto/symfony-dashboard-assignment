<?php

namespace App\Tests\Application\Dashboard;

use App\Application\Dashboard\Query\GetDashboardPageHandler;
use App\Application\Dashboard\Query\GetDashboardPageQuery;
use App\Domain\Dashboard\Entity\DashboardRow;
use App\Domain\Dashboard\Repository\DashboardRowRepository;
use App\Infrastructure\Dashboard\Cache\InMemoryDashboardCache;
use App\Infrastructure\Monitoring\PerformanceLogger;
use PHPUnit\Framework\TestCase;

final class GetDashboardPageHandlerTest extends TestCase
{
    public function testReturnsPagedResults(): void
    {
        $repository = new class implements DashboardRowRepository {
            public function save(DashboardRow $row): void
            {
            }

            public function findPage(int $offset, int $limit, ?string $orderBy = null, string $direction = 'asc'): array
            {
                $rows = [];
                for ($i = 0; $i < $limit; $i++) {
                    $rows[] = new DashboardRow(
                        $offset + $i + 1,
                        'Row ' . ($offset + $i + 1),
                        $offset + $i,
                        new \DateTimeImmutable()
                    );
                }

                return $rows;
            }

            public function count(): int
            {
                return 1000;
            }
        };

        $handler = new GetDashboardPageHandler(
            $repository,
            new InMemoryDashboardCache(),
            new PerformanceLogger()
        );

        $query = new GetDashboardPageQuery(2, 10, 'id', 'asc');

        $result = $handler($query);

        self::assertCount(10, $result);
        self::assertSame(11, $result[0]->id);
        self::assertSame(20, $result[9]->id);
    }

    public function testUsesCacheForRepeatedQueries(): void
    {
        $calls = 0;

        $repository = new class($calls) implements DashboardRowRepository {
            public function __construct(private int &$calls)
            {
            }

            public function save(DashboardRow $row): void
            {
            }

            public function findPage(int $offset, int $limit, ?string $orderBy = null, string $direction = 'asc'): array
            {
                $this->calls++;

                return [new DashboardRow(1, 'Row 1', 1, new \DateTimeImmutable())];
            }

            public function count(): int
            {
                return 1;
            }
        };

        $cache = new InMemoryDashboardCache();
        $handler = new GetDashboardPageHandler(
            $repository,
            $cache,
            new PerformanceLogger()
        );

        $query = new GetDashboardPageQuery(1, 1);

        $handler($query);
        $handler($query);

        self::assertSame(1, $calls, 'Repository should have been called only once due to caching.');
    }
}

