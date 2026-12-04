<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class SearchWildCardExpression extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'wildcard',
    ];

    public \CommercetoolsSDK\DTOs\Order\SearchStringValue $wildcard;
}
