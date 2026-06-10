<?php

declare(strict_types=1);

use App\System\Domain\Repository\UserRepositoryInterface;
use App\System\Domain\Repository\RoleRepositoryInterface;
use App\Workorder\Domain\Repository\WorkorderRepositoryInterface;
use Infrastructure\Persistence\Repository\UserRepository;
use Infrastructure\Persistence\Repository\RoleRepository;
use Infrastructure\Persistence\Repository\WorkorderRepository;

return [
    UserRepositoryInterface::class => UserRepository::class,
    RoleRepositoryInterface::class => RoleRepository::class,
    WorkorderRepositoryInterface::class => WorkorderRepository::class,
];
