<?php

declare(strict_types=1);

namespace Nowo\BreadcrumbKitBundle\Tests\Support;

use Nowo\BreadcrumbKitBundle\Settings\BreadcrumbKitConfig;
use Nowo\BreadcrumbKitBundle\Settings\BreadcrumbKitConfigProviderInterface;

/** Port that a test changes between calls, like a database value saved by an admin. */
final class MutableConfigProvider implements BreadcrumbKitConfigProviderInterface
{
    public int $calls = 0;

    public function __construct(public BreadcrumbKitConfig $config = new BreadcrumbKitConfig())
    {
    }

    public function current(): BreadcrumbKitConfig
    {
        ++$this->calls;

        return $this->config;
    }
}
