<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class SearchFilterExpression extends \Dmorenof\SdkRuntime\DTO
{
    public const array REQUIRED_FIELDS = [
        'filter',
    ];

    public \CommercetoolsSDK\Collections\Order\SearchAndExpression\AndCollection $filter;
}
