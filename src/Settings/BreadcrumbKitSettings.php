<?php

declare(strict_types=1);

namespace Nowo\BreadcrumbKitBundle\Settings;

/**
 * Declared settings of the bundle (2.26, REQ-RUNTIME-004 rule 5), the same list as the table in
 * docs/CONFIGURATION.md.
 *
 * - `source: port`: runtime settings served by {@see BreadcrumbKitConfigProviderInterface}; they may come from the
 *   database (`env_only` false). `key` is the Instance Settings field name (section {@see self::SECTION}).
 * - `source: config`: env-only settings (`env_only` true): compile-time wiring and security controls, read from the
 *   bundle configuration when the container is built and never from the database.
 *
 * `config` is the `nowo_breadcrumb_kit` configuration path. The bundle owns no secret.
 */
final class BreadcrumbKitSettings
{
    /** Instance Settings section name of the runtime settings (key prefix `breadcrumb_kit.`). */
    public const SECTION = 'breadcrumb_kit';

    public const CACHE_TTL = 'cache_ttl';
    public const IMPORT_MAX_BYTES = 'import_max_bytes';

    /** {@see self::SETTINGS} `source` of the settings served by {@see BreadcrumbKitConfigProviderInterface}. */
    public const SOURCE_PORT = 'port';

    /** {@see self::SETTINGS} `source` of the env-only settings. */
    public const SOURCE_CONFIG = 'config';

    /**
     * The env-style settings of the `nowo_breadcrumb_kit` configuration: type, default, secret, env_only, source and
     * configuration path.
     *
     * @var array<string, array{type: string, default: bool|int|string|null, secret: bool, env_only: bool, source: string, config: string}>
     */
    public const SETTINGS = [
        // Runtime settings (REQ-RUNTIME-004): from the bundle configuration or, when the host opts in, the database.
        self::CACHE_TTL => ['type' => 'int', 'default' => BreadcrumbKitConfig::DEFAULT_CACHE_TTL, 'secret' => false, 'env_only' => false, 'source' => self::SOURCE_PORT, 'config' => 'cache.ttl'],
        self::IMPORT_MAX_BYTES => ['type' => 'int', 'default' => BreadcrumbKitConfig::DEFAULT_IMPORT_MAX_BYTES, 'secret' => false, 'env_only' => false, 'source' => self::SOURCE_PORT, 'config' => 'web_ui.import_max_bytes'],

        // Env-only (rule 6): wiring of the provider.
        'runtime_settings.source' => ['type' => 'string', 'default' => 'config', 'secret' => false, 'env_only' => true, 'source' => self::SOURCE_CONFIG, 'config' => 'runtime_settings.source'],
    ];

    /**
     * Every declared setting.
     *
     * @return array<string, array{type: string, default: bool|int|string|null, secret: bool, env_only: bool, source: string, config: string}>
     */
    public static function settings(): array
    {
        return self::SETTINGS;
    }

    /**
     * Keys (Instance Settings field names) of the settings the port serves.
     *
     * @return list<string>
     */
    public static function runtimeKeys(): array
    {
        $keys = [];
        foreach (self::SETTINGS as $key => $setting) {
            if (self::SOURCE_PORT === $setting['source']) {
                $keys[] = $key;
            }
        }

        return $keys;
    }
}
