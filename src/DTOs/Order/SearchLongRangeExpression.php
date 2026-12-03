<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class SearchLongRangeExpression extends \Dmorenof\SdkRuntime\DTO
{
    public const array REQUIRED_FIELDS = [
        'range',
    ];

    public \CommercetoolsSDK\DTOs\Order\SearchLongRangeValue $range;
}
