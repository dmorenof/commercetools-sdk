<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class SearchDateRangeExpression extends \Dmorenof\SdkRuntime\DTO
{
    public const array REQUIRED_FIELDS = [
        'range',
    ];

    public \CommercetoolsSDK\DTOs\Order\SearchDateRangeValue $range;
}
