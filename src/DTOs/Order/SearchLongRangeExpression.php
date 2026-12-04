<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class SearchLongRangeExpression extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'range',
    ];

    public \CommercetoolsSDK\DTOs\Order\SearchLongRangeValue $range;
}
