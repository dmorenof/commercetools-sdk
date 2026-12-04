<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Search;

final class FullTextPrefixExpression extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'fullTextPrefix',
    ];

    public \CommercetoolsSDK\DTOs\Search\FullTextPrefixValue $fullTextPrefix;
}
