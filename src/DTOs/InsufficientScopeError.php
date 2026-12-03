<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class InsufficientScopeError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'message',
    ];
}
