<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class SearchNumberRangeExpression extends \Dmorenof\SdkRuntime\DTO
{
    public const array REQUIRED_FIELDS = [
        'range',
    ];

    public \CommercetoolsSDK\DTOs\Order\SearchNumberRangeValue $range;
}
