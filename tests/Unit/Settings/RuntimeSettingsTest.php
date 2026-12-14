<?php

declare(strict_types=1);

namespace Nowo\BreadcrumbKitBundle\Tests\Unit\Settings;

use Nowo\BreadcrumbKitBundle\DependencyInjection\BreadcrumbKitExtension;
use Nowo\BreadcrumbKitBundle\DependencyInjection\Configuration;
use Nowo\BreadcrumbKitBundle\Settings\BreadcrumbKitConfig;
use Nowo\BreadcrumbKitBundle\Settings\BreadcrumbKitConfigProviderInterface;
use Nowo\BreadcrumbKitBundle\Settings\BreadcrumbKitRuntimeSettingsSection;
use Nowo\BreadcrumbKitBundle\Settings\BreadcrumbKitSettings;
use Nowo\BreadcrumbKitBundle\Settings\ConfiguredBreadcrumbKitConfigProvider;
use Nowo\BreadcrumbKitBundle\Settings\InstanceSettingsBreadcrumbKitConfigProvider;
use Nowo\BreadcrumbKitBundle\Tests\Support\RecordingInstanceSettings;
use Nowo\InstanceSettingsBundle\Section\SettingField;
use PHPUnit\Framework\TestCase;
use Psr\Log\AbstractLogger;
use RuntimeException;
use Stringable;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;
use Symfony\Component\Config\Definition\Processor;
use Symfony\Component\DependencyInjection\ContainerBuilder;

/** REQ-RUNTIME-004 (2.26): the settings port, its value object, the declared settings and the Instance Settings provider and section. */
final class RuntimeSettingsTest extends TestCase
{
    public function testDefaultsMatchTheConfigurationDefaults(): void
    {
        $config = new BreadcrumbKitConfig();
        self::assertSame(60, $config->cacheTtl);
        self::assertSame(2_097_152, $config->importMaxBytes);

        $processed = (new Processor())->processConfiguration(new Configuration(), []);
        foreach (BreadcrumbKitSettings::SETTINGS as $setting) {
            $value = $processed;
            foreach (explode('.', $setting['config']) as $part) {
                self::assertArrayHasKey($part, $value, $setting['config']);
                $value = $value[$part];
            }
            self::assertSame($setting['default'], $value, $setting['config']);
        }
    }

    public function testEveryValueIsClampedToItsRange(): void
    {
        $low = new BreadcrumbKitConfig(-9, 5);
        self::assertSame(0, $low->cacheTtl);
        self::assertSame(1024, $low->importMaxBytes);

        $high = new BreadcrumbKitConfig(99_999_999, 999_999_999);
        self::assertSame(604_800, $high->cacheTtl);
        self::assertSame(52_428_800, $high->importMaxBytes);

        $inside = new BreadcrumbKitConfig(120, 4096);
        self::assertSame(120, $inside->cacheTtl);
        self::assertSame(4096, $inside->importMaxBytes);
    }

    public function testConfiguredProviderServesTheConfiguration(): void
    {
        $provider = new ConfiguredBreadcrumbKitConfigProvider(30, 8192);
        self::assertSame(30, $provider->current()->cacheTtl);
        self::assertSame(8192, $provider->current()->importMaxBytes);
        self::assertSame(60, (new ConfiguredBreadcrumbKitConfigProvider())->current()->cacheTtl);
    }

    public function testInstanceSettingsProviderOverlaysStoredValuesOnEveryCall(): void
    {
        $settings = new RecordingInstanceSettings();
        $provider = new InstanceSettingsBreadcrumbKitConfigProvider($settings, new ConfiguredBreadcrumbKitConfigProvider(30, 8192));

        self::assertSame(30, $provider->current()->cacheTtl, 'nothing stored: the configuration applies');
        self::assertSame(8192, $provider->current()->importMaxBytes);

        // A value saved later applies to the next call, with no rebuild (worker mode).
        $settings->values = ['breadcrumb_kit.cache_ttl' => 5, 'breadcrumb_kit.import_max_bytes' => 4096];
        self::assertSame(5, $provider->current()->cacheTtl);
        self::assertSame(4096, $provider->current()->importMaxBytes);

        // Out of range is clamped, a non-integer falls back to the configuration.
        $settings->values = ['breadcrumb_kit.cache_ttl' => 99_999_999, 'breadcrumb_kit.import_max_bytes' => 'big'];
        self::assertSame(604_800, $provider->current()->cacheTtl);
        self::assertSame(8192, $provider->current()->importMaxBytes);
    }

    public function testOnlyRuntimeKeysAreRead(): void
    {
        $settings = new RecordingInstanceSettings(['breadcrumb_kit.runtime_settings.source' => 'config']);
        (new InstanceSettingsBreadcrumbKitConfigProvider($settings, new ConfiguredBreadcrumbKitConfigProvider()))->current();

        $read = $settings->keys;
        sort($read);
        self::assertSame(['breadcrumb_kit.cache_ttl', 'breadcrumb_kit.import_max_bytes'], $read);
        self::assertSame([], $settings->secretKeys);
    }

    public function testAStoreThatCannotBeReadFallsBackAndLogsTheClassOnly(): void
    {
        $logger = new class extends AbstractLogger {
            /** @var list<array{mixed, string|Stringable, array<mixed>}> */
            public array $records = [];

            public function log($level, string|Stringable $message, array $context = []): void
            {
                $this->records[] = [$level, $message, $context];
            }
        };
        $settings = new RecordingInstanceSettings([], new RuntimeException('detail that must not leak'));
        $provider = new InstanceSettingsBreadcrumbKitConfigProvider($settings, new ConfiguredBreadcrumbKitConfigProvider(30, 8192), $logger);

        self::assertSame(30, $provider->current()->cacheTtl);
        self::assertSame(8192, $provider->current()->importMaxBytes);
        self::assertSame(['exception_class' => RuntimeException::class], $logger->records[0][2]);
        self::assertStringNotContainsString('must not leak', json_encode($logger->records, \JSON_THROW_ON_ERROR));

        // No logger: still falls back.
        self::assertSame(30, (new InstanceSettingsBreadcrumbKitConfigProvider($settings, new ConfiguredBreadcrumbKitConfigProvider(30)))->current()->cacheTtl);
    }

    public function testDeclaredSettingsAndRuntimeKeys(): void
    {
        self::assertSame(BreadcrumbKitSettings::SETTINGS, BreadcrumbKitSettings::settings());
        self::assertSame(['cache_ttl', 'import_max_bytes'], BreadcrumbKitSettings::runtimeKeys());
    }

    public function testSectionDeclaresTheRuntimeFieldsOnly(): void
    {
        $section = new BreadcrumbKitRuntimeSettingsSection();
        self::assertSame('breadcrumb_kit', $section->getName());
        self::assertSame('NowoBreadcrumbKitBundle', $section->getTranslationDomain());
        self::assertSame('settings.breadcrumb_kit.label', $section->getLabel());
        self::assertSame('settings.breadcrumb_kit.intro', $section->getIntro());
        self::assertNotSame('', $section->getIcon());

        $fields = array_map(static fn (SettingField $field): string => $field->name, iterator_to_array($section->getFields(), false));
        self::assertSame(BreadcrumbKitSettings::runtimeKeys(), $fields);
    }

    public function testExtensionDefaultsToTheConfiguredProvider(): void
    {
        $container = new ContainerBuilder();
        $container->setParameter('kernel.default_locale', 'en');
        (new BreadcrumbKitExtension())->load([['cache' => ['ttl' => 12], 'web_ui' => ['import_max_bytes' => 4096]]], $container);

        self::assertSame(ConfiguredBreadcrumbKitConfigProvider::class, (string) $container->getAlias(BreadcrumbKitConfigProviderInterface::class));
        self::assertSame([12, 4096], $container->getDefinition(ConfiguredBreadcrumbKitConfigProvider::class)->getArguments());
        self::assertFalse($container->hasDefinition(BreadcrumbKitRuntimeSettingsSection::class));
        self::assertFalse($container->hasDefinition(InstanceSettingsBreadcrumbKitConfigProvider::class));
    }

    public function testDeprecatedDashboardImportMaxBytesFeedsThePort(): void
    {
        $container = new ContainerBuilder();
        $container->setParameter('kernel.default_locale', 'en');
        (new BreadcrumbKitExtension())->load([['dashboard' => ['import_max_bytes' => 8192]]], $container);

        self::assertSame([60, 8192], $container->getDefinition(ConfiguredBreadcrumbKitConfigProvider::class)->getArguments());
    }

    public function testExtensionOptsInToInstanceSettings(): void
    {
        $container = new ContainerBuilder();
        $container->setParameter('kernel.default_locale', 'en');
        (new BreadcrumbKitExtension())->load([['runtime_settings' => ['source' => 'instance_settings']]], $container);

        self::assertSame(InstanceSettingsBreadcrumbKitConfigProvider::class, (string) $container->getAlias(BreadcrumbKitConfigProviderInterface::class));
        self::assertTrue($container->getDefinition(BreadcrumbKitRuntimeSettingsSection::class)->hasTag('nowo_instance_settings.section'));
    }

    public function testOptInWithoutTheBundleFailsTheBuild(): void
    {
        $container = new ContainerBuilder();
        $container->setParameter('kernel.default_locale', 'en');

        $this->expectException(InvalidConfigurationException::class);
        $this->expectExceptionMessage('instance-settings-bundle is not installed');
        (new BreadcrumbKitExtension('Nowo\\Missing\\InstanceSettingsInterface'))->load([['runtime_settings' => ['source' => 'instance_settings']]], $container);
    }
}
