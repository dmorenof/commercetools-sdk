<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class SearchWildCardExpression extends \Dmorenof\SdkRuntime\DTO
{
    public const array REQUIRED_FIELDS = [
        'wildcard',
    ];

    public \CommercetoolsSDK\DTOs\Order\SearchStringValue $wildcard;
}
