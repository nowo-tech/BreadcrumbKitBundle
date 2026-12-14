<?php

declare(strict_types=1);

namespace Nowo\BreadcrumbKitBundle\Settings;

/**
 * Source of the env-style runtime settings of the bundle (2.26, REQ-RUNTIME-004): the item-list cache lifetime and the
 * largest dashboard import file. The full list, env-only settings included, is {@see BreadcrumbKitSettings::SETTINGS}.
 *
 * The bundle asks the port on every use (each item-list cache write, each dashboard import), never once when the
 * container is built, so a value changed in the database applies to the next use without a cache clear or a worker
 * restart. The returned {@see BreadcrumbKitConfig} clamps every number itself: an implementation is never trusted.
 *
 * Default implementations: {@see ConfiguredBreadcrumbKitConfigProvider} (bundle configuration and env, the 2.25
 * behaviour) and, when the host sets `runtime_settings.source: instance_settings`,
 * {@see InstanceSettingsBreadcrumbKitConfigProvider} (the `breadcrumb_kit` Instance Settings section over the bundle
 * configuration). A host serves the settings from its own store by aliasing this interface to its service. An
 * implementation must be worker-safe: do not memoize across requests, or reset the memo with `kernel.reset`.
 */
interface BreadcrumbKitConfigProviderInterface
{
    /**
     * Effective settings for a use happening now.
     */
    public function current(): BreadcrumbKitConfig;
}
