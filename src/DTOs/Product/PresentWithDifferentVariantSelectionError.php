<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class PresentWithDifferentVariantSelectionError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'existingVariantSelection',
        'message',
        'product',
    ];

    public \CommercetoolsSDK\DTOs\Product\VariantSelection $existingVariantSelection;
    public \CommercetoolsSDK\DTOs\Product\Reference $product;
}
