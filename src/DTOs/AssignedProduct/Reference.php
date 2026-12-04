<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\AssignedProduct;

final class Reference extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'product',
    ];

    public \CommercetoolsSDK\DTOs\Product\Reference $product;
    public \CommercetoolsSDK\DTOs\Product\VariantExclusion $variantExclusion;
    public \CommercetoolsSDK\DTOs\Product\VariantSelection $variantSelection;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'variantExclusion' => $value instanceof \stdClass ? $this->variantExclusion = new \CommercetoolsSDK\DTOs\Product\VariantExclusion($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
