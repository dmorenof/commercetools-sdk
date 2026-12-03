<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class RemoveAssetAction extends \CommercetoolsSDK\DTOs\Product\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    /**
     * The `id` of the Asset to remove.
     */
    public string $assetId;
    /**
     * The `key` of the Asset to remove.
     */
    public string $assetKey;
    /**
     * The `sku` of the ProductVariant to update.
     */
    public string $sku;
    /**
     * Whether only the staged Asset is removed. If `false`, both the current and staged Asset is removed.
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
            'assetId' => is_string($value) ? $this->assetId = $value : parent::assignMember($name, $value),
            'assetKey' => is_string($value) ? $this->assetKey = $value : parent::assignMember($name, $value),
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            'variantId' => is_int($value) ? $this->variantId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
