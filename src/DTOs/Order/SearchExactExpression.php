<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class SearchExactExpression extends \Dmorenof\SdkRuntime\DTO
{
    public const array REQUIRED_FIELDS = [
        'exact',
    ];

    public \CommercetoolsSDK\DTOs\Order\SearchAnyValue $exact;
}
