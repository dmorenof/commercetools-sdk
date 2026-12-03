<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class AssignmentMissingError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'message',
        'product',
    ];

    public \CommercetoolsSDK\DTOs\Product\Reference $product;
}
