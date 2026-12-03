<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Resource;

final class NotFoundError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'message',
    ];
}
