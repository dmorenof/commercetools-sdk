<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\GraphQL;

final class ProductAssignmentMissingError extends \CommercetoolsSDK\DTOs\GraphQL\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'product',
    ];

    public \CommercetoolsSDK\DTOs\Product\Reference $product;
}
