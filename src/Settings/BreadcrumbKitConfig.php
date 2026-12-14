<?php

declare(strict_types=1);

namespace Nowo\BreadcrumbKitBundle\Settings;

/**
 * Effective runtime settings of the bundle (REQ-RUNTIME-004). Immutable; clamps every value to its range.
 */
final readonly class BreadcrumbKitConfig
{
    public const DEFAULT_CACHE_TTL = 60;
    public const MIN_CACHE_TTL = 0;
    public const MAX_CACHE_TTL = 604_800;

    public const DEFAULT_IMPORT_MAX_BYTES = 2_097_152;
    public const MIN_IMPORT_MAX_BYTES = 1024;
    public const MAX_IMPORT_MAX_BYTES = 52_428_800;

    /** Seconds the cached item list of a collection lives (0 expires it at once). */
    public int $cacheTtl;

    /** Largest dashboard import file in bytes. */
    public int $importMaxBytes;

    public function __construct(int $cacheTtl = self::DEFAULT_CACHE_TTL, int $importMaxBytes = self::DEFAULT_IMPORT_MAX_BYTES)
    {
        $this->cacheTtl = self::clamp($cacheTtl, self::MIN_CACHE_TTL, self::MAX_CACHE_TTL);
        $this->importMaxBytes = self::clamp($importMaxBytes, self::MIN_IMPORT_MAX_BYTES, self::MAX_IMPORT_MAX_BYTES);
    }

    private static function clamp(int $value, int $min, int $max): int
    {
        if ($value < $min) {
            return $min;
        }

        return $value > $max ? $max : $value;
    }
}
