<?php

declare(strict_types=1);

namespace Nowo\BreadcrumbKitBundle\Settings;

use Nowo\BreadcrumbKitBundle\NowoBreadcrumbKitBundle;
use Nowo\InstanceSettingsBundle\Section\AbstractSettingsSection;
use Nowo\InstanceSettingsBundle\Section\SettingField;
use Symfony\Component\Validator\Constraints\Range;

/**
 * The `breadcrumb_kit` Instance Settings section (2.26, REQ-RUNTIME-004): the runtime settings of
 * {@see BreadcrumbKitSettings} that may come from the database. Registered only with
 * `runtime_settings.source: instance_settings`. Every field left empty falls back to the bundle configuration
 * ({@see InstanceSettingsBreadcrumbKitConfigProvider}). The ranges match the clamps of {@see BreadcrumbKitConfig}.
 */
final class BreadcrumbKitRuntimeSettingsSection extends AbstractSettingsSection
{
    /**
     * `breadcrumb_kit`.
     */
    public function getName(): string
    {
        return BreadcrumbKitSettings::SECTION;
    }

    /**
     * Title key.
     */
    public function getLabel(): string
    {
        return 'settings.breadcrumb_kit.label';
    }

    /**
     * `NowoBreadcrumbKitBundle`.
     */
    public function getTranslationDomain(): string
    {
        return NowoBreadcrumbKitBundle::TRANSLATION_DOMAIN;
    }

    /**
     * Intro key.
     */
    public function getIntro(): string
    {
        return 'settings.breadcrumb_kit.intro';
    }

    /**
     * UiKit icon.
     */
    public function getIcon(): string
    {
        return 'tabler:route';
    }

    /**
     * Fields in form order.
     *
     * @return iterable<SettingField>
     */
    public function getFields(): iterable
    {
        yield SettingField::int(BreadcrumbKitSettings::CACHE_TTL, null, 'settings.breadcrumb_kit.cache_ttl', constraints: [new Range(min: BreadcrumbKitConfig::MIN_CACHE_TTL, max: BreadcrumbKitConfig::MAX_CACHE_TTL)]);
        yield SettingField::int(BreadcrumbKitSettings::IMPORT_MAX_BYTES, null, 'settings.breadcrumb_kit.import_max_bytes', constraints: [new Range(min: BreadcrumbKitConfig::MIN_IMPORT_MAX_BYTES, max: BreadcrumbKitConfig::MAX_IMPORT_MAX_BYTES)]);
    }
}
