<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

/**
 * Given the mode of Product Selection, this assignment refers to, it may contain:
 *
 * - `variantSelection` field for a Product Selection with `Individual` [ProductSelectionMode](ctp:api:type:ProductSelectionMode).
 * - `variantExclusion` field for a Product Selection with `IndividualExclusion` [ProductSelectionMode](ctp:api:type:ProductSelectionMode).
 */
final class SelectionAssignment extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'product',
        'productSelection',
    ];

    public \CommercetoolsSDK\DTOs\Product\Reference $product;
    public \CommercetoolsSDK\DTOs\Product\SelectionReference $productSelection;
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
