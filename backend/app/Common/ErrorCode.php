<?php

declare(strict_types=1);

namespace App\Common;

class ErrorCode
{
    public const SUCCESS = 0;

    public const PARAM_INVALID = 4001;

    public const UNAUTHORIZED = 4002;

    public const PERMISSION_DENIED = 4003;

    public const NOT_FOUND = 4004;

    public const WORKORDER_STATUS_INVALID = 4010;

    public const WORKORDER_ALREADY_GRABBED = 4011;

    public const WORKORDER_OPTIMISTIC_LOCK_FAIL = 4012;

    public const GRAB_CONFLICT = 4013;

    public const INTERNAL_ERROR = 5000;
}
