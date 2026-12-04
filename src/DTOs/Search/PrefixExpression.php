<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Search;

final class PrefixExpression extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'prefix',
    ];

    public \CommercetoolsSDK\DTOs\Search\AnyValue $prefix;
}
