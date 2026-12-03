<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Extension;

final class CircularDependencyError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'message',
    ];
}
