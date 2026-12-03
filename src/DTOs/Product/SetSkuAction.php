<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SetSkuAction extends \CommercetoolsSDK\DTOs\Product\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'variantId',
    ];

    /**
     * Value to set. Must be unique across all ProductVariants in a Project. If omitted, any existing value is removed.
     */
    public string $sku;
    /**
     * Whether only the staged `sku` is updated. If `false`, both the current and staged `sku` are updated.
     */
    public bool $staged;
    /**
     * The `id` of the ProductVariant to update.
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
