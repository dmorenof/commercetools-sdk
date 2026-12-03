<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class TailoringSetAssetTagsAction extends \CommercetoolsSDK\DTOs\Product\TailoringUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    /**
     * The `id` of the Asset to update.
     */
    public string $assetId;
    /**
     * The `key` of the Asset to update.
     */
    public string $assetKey;
    /**
     * The `sku` of the tailored ProductVariant to update.
     */
    public string $sku;
    /**
     * Whether only the staged Asset is updated. If `false`, both the current and staged Asset is updated.
     */
    public bool $staged;
    /**
     * Keywords for categorizing and organizing Assets.
     */
    public \CommercetoolsSDK\Collections\StringCollection $tags;
    /**
     * The `id` of the tailored ProductVariant to update.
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
            'tags' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->tags = new \CommercetoolsSDK\Collections\StringCollection($value) : parent::assignMember($name, $value),
            'variantId' => is_int($value) ? $this->variantId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
