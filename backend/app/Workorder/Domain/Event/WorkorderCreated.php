<?php

declare(strict_types=1);

namespace App\Workorder\Domain\Event;

use App\Common\Event\AbstractEvent;
use App\Workorder\Domain\Model\Workorder;

class WorkorderCreated extends AbstractEvent
{
    public function __construct(
        public readonly Workorder $workorder
    ) {
        parent::__construct();
    }
}
