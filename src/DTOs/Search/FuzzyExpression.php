<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Search;

final class FuzzyExpression extends \Dmorenof\SdkRuntime\DTO
{
    public const array REQUIRED_FIELDS = [
        'fuzzy',
    ];

    public \CommercetoolsSDK\DTOs\Search\FuzzyValue $fuzzy;
}
