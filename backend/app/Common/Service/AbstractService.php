<?php

declare(strict_types=1);

namespace App\Common\Service;

use Hyperf\Di\Annotation\Inject;
use Psr\Container\ContainerInterface;

abstract class AbstractService
{
    #[Inject]
    protected ContainerInterface $container;
}
