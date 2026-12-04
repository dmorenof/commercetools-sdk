<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Search;

final class ExistsExpression extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'exists',
    ];

    public \CommercetoolsSDK\DTOs\Search\ExistsValue $exists;
}
