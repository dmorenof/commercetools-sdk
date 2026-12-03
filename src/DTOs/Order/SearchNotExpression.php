<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class SearchNotExpression extends \Dmorenof\SdkRuntime\DTO
{
    public const array REQUIRED_FIELDS = [
        'not',
    ];

    public \CommercetoolsSDK\Collections\Order\SearchAndExpression\AndCollection $not;
}
