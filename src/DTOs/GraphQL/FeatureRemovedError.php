<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\GraphQL;

final class FeatureRemovedError extends \CommercetoolsSDK\DTOs\GraphQL\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
    ];
}
