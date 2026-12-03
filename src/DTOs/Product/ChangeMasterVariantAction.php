<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class ChangeMasterVariantAction extends \CommercetoolsSDK\DTOs\Product\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    /**
     * The `sku` of the ProductVariant to become the Master Variant.
     */
    public string $sku;
    /**
     * Whether only the staged Master Variant is changed. If `false`, both the current and staged Master Variant are changed.
     */
    public bool $staged;
    /**
     * The `id` of the ProductVariant to become the Master Variant.
     * Format: int64
     */
    public int $variantId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            'variantId' => is_int($value) ? $this->variantId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
