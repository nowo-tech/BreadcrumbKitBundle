<?php

declare(strict_types=1);

namespace Nowo\BreadcrumbKitBundle\Settings;

use Nowo\InstanceSettingsBundle\Settings\InstanceSettingsInterface;
use Psr\Log\LoggerInterface;
use Throwable;

/**
 * {@see BreadcrumbKitConfigProviderInterface} over the `breadcrumb_kit` Instance Settings section
 * ({@see BreadcrumbKitRuntimeSettingsSection}); every field left empty falls back to the bundle configuration
 * ({@see ConfiguredBreadcrumbKitConfigProvider}). Selected with `runtime_settings.source: instance_settings`.
 *
 * Only the runtime keys of {@see BreadcrumbKitSettings::runtimeKeys()} are read: an env-only setting is never taken
 * from the database. Every value goes through the clamps of {@see BreadcrumbKitConfig}.
 *
 * Reads the store on every call and keeps nothing (Instance Settings memoizes per request and clears its memo when a
 * section is saved), so a saved value applies to the next use, in FPM and in worker mode. A store that cannot be read
 * never breaks a page or an import: the bundle configuration applies and a warning without any value is logged.
 */
final readonly class InstanceSettingsBreadcrumbKitConfigProvider implements BreadcrumbKitConfigProviderInterface
{
    /**
     * @param InstanceSettingsInterface            $settings Instance Settings (the `breadcrumb_kit` section)
     * @param BreadcrumbKitConfigProviderInterface $fallback bundle configuration ({@see ConfiguredBreadcrumbKitConfigProvider})
     * @param LoggerInterface|null                 $logger   warnings without any stored value
     */
    public function __construct(
        private InstanceSettingsInterface $settings,
        private BreadcrumbKitConfigProviderInterface $fallback,
        private ?LoggerInterface $logger = null,
    ) {
    }

    /**
     * Stored values over the bundle configuration.
     */
    public function current(): BreadcrumbKitConfig
    {
        $fallback = $this->fallback->current();

        try {
            return new BreadcrumbKitConfig(
                $this->settings->getInt($this->key(BreadcrumbKitSettings::CACHE_TTL)) ?? $fallback->cacheTtl,
                $this->settings->getInt($this->key(BreadcrumbKitSettings::IMPORT_MAX_BYTES)) ?? $fallback->importMaxBytes,
            );
        } catch (Throwable $e) {
            // The exception class only: a store error message is not needed and could quote a value.
            $this->logger?->warning('Breadcrumb Kit settings could not be read from the instance settings ({exception_class}); using the bundle configuration.', ['exception_class' => $e::class]);

            return $fallback;
        }
    }

    private function key(string $field): string
    {
        return BreadcrumbKitSettings::SECTION.'.'.$field;
    }
}
