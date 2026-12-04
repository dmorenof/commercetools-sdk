<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Search;

final class DateTimeRangeExpression extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'range',
    ];

    public \CommercetoolsSDK\DTOs\Search\DateTimeRangeValue $range;
}
