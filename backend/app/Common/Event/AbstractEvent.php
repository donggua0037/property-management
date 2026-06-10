<?php

declare(strict_types=1);

namespace App\Common\Event;

use DateTimeImmutable;

abstract class AbstractEvent
{
    public readonly DateTimeImmutable $occurredAt;

    public function __construct()
    {
        $this->occurredAt = new DateTimeImmutable();
    }
}
