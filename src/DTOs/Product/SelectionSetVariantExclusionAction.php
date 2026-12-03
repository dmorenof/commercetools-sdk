<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SelectionSetVariantExclusionAction extends \CommercetoolsSDK\DTOs\Product\SelectionUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'product',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Product\ResourceIdentifier $product;
    public \CommercetoolsSDK\DTOs\Product\VariantExclusion $variantExclusion;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'variantExclusion' => $value instanceof \stdClass ? $this->variantExclusion = new \CommercetoolsSDK\DTOs\Product\VariantExclusion($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
