<?php

namespace App\Application\Dashboard\Query;

use App\Application\Dashboard\ReadModel\DashboardRowView;
use App\Domain\Dashboard\Repository\DashboardRowRepository;
use App\Infrastructure\Dashboard\Cache\InMemoryDashboardCache;
use App\Infrastructure\Monitoring\PerformanceLogger;

final class GetDashboardPageHandler
{
    public function __construct(
        private readonly DashboardRowRepository $repository,
        private readonly InMemoryDashboardCache $cache,
        private readonly PerformanceLogger $performanceLogger,
    ) {
    }

    /**
     * @return DashboardRowView[]
     */
    public function __invoke(GetDashboardPageQuery $query): array
    {
        $offset = ($query->page - 1) * $query->pageSize;

        $cacheKey = sprintf(
            'dashboard_page_%d_%d_%s_%s',
            $query->page,
            $query->pageSize,
            $query->orderBy ?? 'none',
            $query->direction
        );

        return $this->performanceLogger->measure('get_dashboard_page', function () use ($offset, $query, $cacheKey): array {
            return $this->cache->get($cacheKey, function () use ($offset, $query): array {
                $rows = $this->repository->findPage(
                    $offset,
                    $query->pageSize,
                    $query->orderBy,
                    $query->direction
                );

                $views = [];
                foreach ($rows as $row) {
                    $views[] = new DashboardRowView(
                        $row->getId(),
                        $row->getName(),
                        $row->getValue(),
                        $row->getCreatedAt()
                    );
                }

                return $views;
            });
        });
    }
}

