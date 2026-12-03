<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Search;

final class FullTextPrefixExpression extends \Dmorenof\SdkRuntime\DTO
{
    public const array REQUIRED_FIELDS = [
        'fullTextPrefix',
    ];

    public \CommercetoolsSDK\DTOs\Search\FullTextPrefixValue $fullTextPrefix;
}
