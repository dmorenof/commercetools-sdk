<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Search;

final class ExactExpression extends \Dmorenof\SdkRuntime\DTO
{
    public const array REQUIRED_FIELDS = [
        'exact',
    ];

    public \CommercetoolsSDK\DTOs\Search\ExactValue $exact;
}
