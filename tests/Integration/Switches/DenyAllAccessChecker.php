<?php

declare(strict_types=1);

namespace Nowo\BreadcrumbKitBundle\Tests\Integration\Switches;

use Nowo\BreadcrumbKitBundle\Security\BreadcrumbKitAccessCheckerInterface;

final class DenyAllAccessChecker implements BreadcrumbKitAccessCheckerInterface
{
    public function canAccess(object $user): bool
    {
        return false;
    }
}
