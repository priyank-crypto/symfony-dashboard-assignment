<?php

namespace App\Infrastructure\Monitoring;

final class PerformanceLogger
{
    /**
     * @template T
     * @param callable():T $callback
     * @return T
     */
    public function measure(string $operationName, callable $callback)
    {
        $start = microtime(true);
        try {
            return $callback();
        } finally {
            $durationMs = (microtime(true) - $start) * 1000;
            error_log(sprintf('[performance] %s took %.2f ms', $operationName, $durationMs));
        }
    }
}

