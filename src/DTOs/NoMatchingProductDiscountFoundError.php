<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class NoMatchingProductDiscountFoundError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'message',
    ];
}
