<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Query;

final class TimedOutError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'message',
    ];
}
