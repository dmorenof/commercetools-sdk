<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SelectionSetVariantSelectionAction extends \CommercetoolsSDK\DTOs\Product\SelectionUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'product',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Product\ResourceIdentifier $product;
    public \CommercetoolsSDK\DTOs\Product\VariantSelection $variantSelection;
}
