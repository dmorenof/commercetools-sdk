<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class SearchPrefixExpression extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'prefix',
    ];

    public \CommercetoolsSDK\DTOs\Order\SearchStringValue $prefix;
}
