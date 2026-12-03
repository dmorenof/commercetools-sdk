<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SelectionVariantSelectionChangedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'product',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Product\VariantSelection $newVariantSelection;
    public \CommercetoolsSDK\DTOs\Product\VariantSelection $oldVariantSelection;
    public \CommercetoolsSDK\DTOs\Product\Reference $product;
}
