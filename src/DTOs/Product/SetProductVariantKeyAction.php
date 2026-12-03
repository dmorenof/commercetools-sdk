<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SetProductVariantKeyAction extends \CommercetoolsSDK\DTOs\Product\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    /**
     * Value to set. Must be unique among ProductVariants in the same Product. If omitted, any existing value is removed.
     */
    public string $key;
    /**
     * The `sku` of the ProductVariant to update.
     */
    public string $sku;
    /**
     * Whether only the staged `key` is set. If `false`, both the current and staged `key` are set.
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
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            'variantId' => is_int($value) ? $this->variantId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
