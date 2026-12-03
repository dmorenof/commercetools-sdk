<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Search;

final class FilterExpression extends \Dmorenof\SdkRuntime\DTO
{
    public const array REQUIRED_FIELDS = [
        'filter',
    ];

    public \CommercetoolsSDK\Collections\Search\AndExpression\AndCollection $filter;
}
