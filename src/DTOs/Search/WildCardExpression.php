<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Search;

final class WildCardExpression extends \Dmorenof\SdkRuntime\DTO
{
    public const array REQUIRED_FIELDS = [
        'wildcard',
    ];

    public \CommercetoolsSDK\DTOs\Search\AnyValue $wildcard;
}
