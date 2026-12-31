<?php

declare(strict_types=1);

namespace Nowo\BreadcrumbKitBundle\Tests\Integration\Switches;

use Nowo\BreadcrumbKitBundle\EventSubscriber\DashboardAccessSubscriber;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\Filesystem\Filesystem;

/**
 * `security.allow_unauthenticated` written as `%env(...)%` on a real kernel: the build says that it takes a literal.
 */
final class EnvSwitchesTest extends TestCase
{
    private const SWITCH = '%env(bool:NOWO_TEST_SWITCH)%';

    protected function setUp(): void
    {
        (new Filesystem())->remove(SwitchesKernel::baseDir());
        self::setVariable('0');
    }

    protected function tearDown(): void
    {
        self::setVariable(null);
        (new Filesystem())->remove(SwitchesKernel::baseDir());
    }

    /**
     * @return iterable<string, array{array<string, mixed>, array<string, mixed>}>
     */
    public static function variables(): iterable
    {
        yield 'variable' => [['allow_unauthenticated' => self::SWITCH], []];
        yield 'the application uses the same expression' => [['allow_unauthenticated' => self::SWITCH], ['app.switch' => self::SWITCH]];
        yield 'parameter that holds a variable' => [['allow_unauthenticated' => '%app.switch%'], ['app.switch' => self::SWITCH]];
        yield 'with an access_checker' => [['allow_unauthenticated' => self::SWITCH, 'access_checker' => 'app.checker'], ['app.switch' => self::SWITCH]];
    }

    /**
     * @param array<string, mixed> $security
     * @param array<string, mixed> $parameters
     */
    #[DataProvider('variables')]
    public function testAllowUnauthenticatedRefusesAVariable(array $security, array $parameters): void
    {
        $this->expectException(InvalidConfigurationException::class);
        $this->expectExceptionMessage('"nowo_breadcrumb_kit.security.allow_unauthenticated" must be a literal true or false');
        $this->container($security, $parameters);
    }

    public function testAParameterThatHoldsALiteralWorks(): void
    {
        $security = ['allow_unauthenticated' => '%app.switch%'];
        self::assertTrue($this->container($security, ['app.switch' => false])->has(DashboardAccessSubscriber::class));
        (new Filesystem())->remove(SwitchesKernel::baseDir());
        self::assertFalse($this->container($security, ['app.switch' => true])->has(DashboardAccessSubscriber::class));
    }

    /**
     * @param array<string, mixed> $security
     * @param array<string, mixed> $parameters
     */
    private function container(array $security, array $parameters): ContainerInterface
    {
        $kernel = new SwitchesKernel($security, $parameters);
        $kernel->boot();

        return $kernel->getContainer();
    }

    private static function setVariable(?string $value): void
    {
        $_ENV['NOWO_TEST_SWITCH'] = $value; // @phpstan-ignore frankenphp.worker.noEnvMutation
    }
}
