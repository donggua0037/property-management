<?php

declare(strict_types=1);

namespace App\System\Domain\Event;

use App\Common\Event\AbstractEvent;
use App\System\Domain\Model\User;

class UserRegistered extends AbstractEvent
{
    public function __construct(
        public readonly User $user
    ) {
        parent::__construct();
    }
}
