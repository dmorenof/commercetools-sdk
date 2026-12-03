<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Search;

final class DateRangeExpression extends \Dmorenof\SdkRuntime\DTO
{
    public const array REQUIRED_FIELDS = [
        'range',
    ];

    public \CommercetoolsSDK\DTOs\Search\DateRangeValue $range;
}
