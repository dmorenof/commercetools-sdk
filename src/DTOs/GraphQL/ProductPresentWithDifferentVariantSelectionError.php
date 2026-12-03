<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\GraphQL;

final class ProductPresentWithDifferentVariantSelectionError extends \CommercetoolsSDK\DTOs\GraphQL\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'existingVariantSelection',
        'product',
    ];

    public \CommercetoolsSDK\DTOs\Product\VariantSelection $existingVariantSelection;
    public \CommercetoolsSDK\DTOs\Product\Reference $product;
}
