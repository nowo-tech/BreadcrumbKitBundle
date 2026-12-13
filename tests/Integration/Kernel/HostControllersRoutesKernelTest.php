<?php

declare(strict_types=1);

namespace Nowo\BreadcrumbKitBundle\Tests\Integration\Kernel;

use PHPUnit\Framework\TestCase;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Loader\AttributeServicesLoader;
use Symfony\Component\Routing\RouterInterface;

/**
 * REQ-SF-004 rule 7: the dashboard routes exist only when the host imports the bundle routing; the host's default
 * `routing.controllers` resource (Symfony >= 7.3) must not pick the bundle controllers up.
 */
final class HostControllersRoutesKernelTest extends TestCase
{
    private ?HostControllersRoutesTestKernel $kernel = null;

    protected function setUp(): void
    {
        if (!class_exists(AttributeServicesLoader::class)) {
            self::markTestSkipped('The routing.controllers resource needs symfony/routing >= 7.3.');
        }
    }

    protected function tearDown(): void
    {
        $this->kernel?->shutdown();
        (new Filesystem())->remove(HostControllersRoutesTestKernel::baseDir());
    }

    public function testRoutingControllersDoesNotRegisterTheDashboardRoutes(): void
    {
        $names = array_keys(self::routerOf($this->bootKernel(false))->getRouteCollection()->all());

        self::assertSame([], array_values(array_filter($names, static fn (string $name): bool => str_starts_with($name, 'nowo_breadcrumb_kit'))));
    }

    public function testImportedDashboardRoutesKeepThePrefixAndServeTheIndex(): void
    {
        $kernel = $this->bootKernel(true);
        $router = self::routerOf($kernel);

        self::assertSame('/admin/breadcrumbs/', $router->getRouteCollection()->get('nowo_breadcrumb_kit_dashboard_index')?->getPath());
        self::assertSame('/admin/breadcrumbs/collections', $router->getRouteCollection()->get('nowo_breadcrumb_kit_dashboard_collections_index')?->getPath());

        // AbstractController::redirectToRoute() needs the service-subscriber container (explicit tag).
        $response = $kernel->handle(Request::create('/admin/breadcrumbs/'));

        self::assertSame(302, $response->getStatusCode());
        self::assertSame('/admin/breadcrumbs/collections', $response->headers->get('Location'));
    }

    private function bootKernel(bool $importBundleRoutes): HostControllersRoutesTestKernel
    {
        (new Filesystem())->remove(HostControllersRoutesTestKernel::baseDir());
        $kernel = new HostControllersRoutesTestKernel($importBundleRoutes);
        $this->kernel = $kernel;
        $kernel->boot();

        return $kernel;
    }

    private static function routerOf(HostControllersRoutesTestKernel $kernel): RouterInterface
    {
        $router = $kernel->getContainer()->get('router');
        self::assertInstanceOf(RouterInterface::class, $router);

        return $router;
    }
}
