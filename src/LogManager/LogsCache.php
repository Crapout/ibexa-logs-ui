<?php

declare(strict_types=1);

namespace IbexaLogsUi\Bundle\LogManager;

use Symfony\Component\Cache\Adapter\FilesystemAdapter;
use Symfony\Component\Cache\CacheItem;

class LogsCache
{
    private FilesystemAdapter $cacheSystem;

    public function __construct(
        private readonly string $logPath,
        private readonly string $cacheDirectory,
    ) {
        $this->cacheSystem = new FilesystemAdapter('ibexa_logs_ui', 0, $this->cacheDirectory);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function get(callable $setter): array
    {
        /** @var CacheItem $cacheItem */
        $cacheItem = $this->cacheSystem->getItem($this->getCacheKey());

        if ($cacheItem->isHit()) {
            $value = $cacheItem->get();

            return \is_array($value) ? $value : [];
        }

        $value = $setter();

        $cacheItem
            ->set($value)
            ->expiresAfter(300);

        $this->cacheSystem->save($cacheItem);

        return $value;
    }

    public function clear(): bool
    {
        return $this->cacheSystem->deleteItem($this->getCacheKey());
    }

    private function getCacheKey(): string
    {
        return 'ibexa_logs_ui.' . md5($this->logPath);
    }
}
