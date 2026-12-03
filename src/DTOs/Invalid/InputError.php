<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Invalid;

final class InputError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'message',
    ];
}
