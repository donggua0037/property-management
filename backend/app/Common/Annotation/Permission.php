<?php

declare(strict_types=1);

namespace App\Common\Annotation;

use Attribute;
use Hyperf\Di\Annotation\AbstractAnnotation;

#[Attribute(Attribute::TARGET_METHOD | Attribute::TARGET_CLASS)]
class Permission extends AbstractAnnotation
{
    public function __construct(
        public string|array|null $code = null,
        public ?string $message = '无权限',
    ) {
    }

    public function collectClass(string $className): void
    {
        PermissionCollector::addClass($className, $this);
    }

    public function collectMethod(string $className, ?string $target): void
    {
        PermissionCollector::addMethod($className, $target, $this);
    }
}
