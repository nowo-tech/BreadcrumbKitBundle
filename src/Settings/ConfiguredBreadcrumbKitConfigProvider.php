<?php

declare(strict_types=1);

namespace Nowo\BreadcrumbKitBundle\Settings;

/**
 * {@see BreadcrumbKitConfigProviderInterface} that reads only the bundle configuration (and the `%env()%` values in
 * it): the 2.25 behaviour, and the default unless the host opts in to `runtime_settings.source: instance_settings` or
 * aliases the port to its own provider.
 *
 * The values are fixed for the process (they come from env and YAML), so the provider builds its settings once.
 * Immutable and stateless: worker-safe.
 */
final readonly class ConfiguredBreadcrumbKitConfigProvider implements BreadcrumbKitConfigProviderInterface
{
    private BreadcrumbKitConfig $config;

    /**
     * @param int $cacheTtl       `cache.ttl`
     * @param int $importMaxBytes `web_ui.import_max_bytes`
     */
    public function __construct(
        int $cacheTtl = BreadcrumbKitConfig::DEFAULT_CACHE_TTL,
        int $importMaxBytes = BreadcrumbKitConfig::DEFAULT_IMPORT_MAX_BYTES,
    ) {
        $this->config = new BreadcrumbKitConfig($cacheTtl, $importMaxBytes);
    }

    /**
     * The configured settings.
     */
    public function current(): BreadcrumbKitConfig
    {
        return $this->config;
    }
}
