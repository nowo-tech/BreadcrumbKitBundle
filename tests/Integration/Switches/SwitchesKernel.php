<?php

declare(strict_types=1);

namespace Nowo\BreadcrumbKitBundle\Tests\Integration\Switches;

use Doctrine\Bundle\DoctrineBundle\DoctrineBundle;
use Nowo\BreadcrumbKitBundle\EventSubscriber\DashboardAccessSubscriber;
use Nowo\BreadcrumbKitBundle\NowoBreadcrumbKitBundle;
use Nowo\FormKitBundle\NowoFormKitBundle;
use Nowo\UiKitBundle\NowoUiKitBundle;
use Symfony\Bundle\FrameworkBundle\FrameworkBundle;
use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Bundle\TwigBundle\TwigBundle;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Kernel;
use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;

/**
 * Host application with the dashboard on and debug off: every compiler pass runs and the container is dumped.
 */
final class SwitchesKernel extends Kernel implements CompilerPassInterface
{
    use MicroKernelTrait;

    /**
     * @param array<string, mixed> $security   the `security` section of the bundle
     * @param array<string, mixed> $parameters container parameters of the application
     */
    public function __construct(private readonly array $security, private readonly array $parameters)
    {
        parent::__construct('switches', false);
    }

    public function registerBundles(): iterable
    {
        yield new FrameworkBundle();
        yield new TwigBundle();
        yield new DoctrineBundle();
        yield new NowoUiKitBundle();
        yield new NowoFormKitBundle();
        yield new NowoBreadcrumbKitBundle();
    }

    public function process(ContainerBuilder $container): void
    {
        if ($container->hasDefinition(DashboardAccessSubscriber::class)) {
            $container->getDefinition(DashboardAccessSubscriber::class)->setPublic(true);
        }
    }

    public function getProjectDir(): string
    {
        return \dirname(__DIR__, 3);
    }

    public function getCacheDir(): string
    {
        return self::baseDir().'/cache';
    }

    public function getLogDir(): string
    {
        return self::baseDir().'/log';
    }

    public static function baseDir(): string
    {
        return sys_get_temp_dir().'/nowo-breadcrumb-kit-switches';
    }

    private function configureContainer(ContainerConfigurator $container): void
    {
        foreach ($this->parameters as $name => $value) {
            $container->parameters()->set($name, $value);
        }
        $container->extension('framework', [
            'secret' => 'test',
            'test' => true,
            'http_method_override' => false,
            'csrf_protection' => true,
            'form' => ['csrf_protection' => true],
            'session' => ['storage_factory_id' => 'session.storage.factory.mock_file'],
            'router' => ['utf8' => true],
        ]);
        $container->extension('doctrine', [
            'dbal' => ['url' => 'sqlite:///:memory:'],
            'orm' => ['mappings' => ['NowoBreadcrumbKitBundle' => [
                'type' => 'attribute',
                'is_bundle' => false,
                'dir' => \dirname(__DIR__, 3).'/src/Entity',
                'prefix' => 'Nowo\\BreadcrumbKitBundle\\Entity',
            ]]],
        ]);
        $container->extension('nowo_breadcrumb_kit', [
            'web_ui' => ['enabled' => true, 'path_prefix' => '/admin/breadcrumbs'],
            'security' => $this->security,
        ]);
        $container->services()->set('security.authorization_checker', DenyAllAuthorizationChecker::class);
        $container->services()->alias(AuthorizationCheckerInterface::class, 'security.authorization_checker');
        $container->services()->set('app.checker', DenyAllAccessChecker::class);
    }

    private function configureRoutes(RoutingConfigurator $routes): void
    {
    }
}
