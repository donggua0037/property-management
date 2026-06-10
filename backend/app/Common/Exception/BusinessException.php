<?php

declare(strict_types=1);

namespace App\Common\Exception;

use Throwable;

class BusinessException extends \RuntimeException
{
    public function __construct(
        string $message,
        int $code = 1,
        ?Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }

    public function toArray(): array
    {
        return [
            'code' => $this->code,
            'message' => $this->message,
        ];
    }
}
