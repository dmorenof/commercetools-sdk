<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class TailoringMoveImageToPositionAction extends \CommercetoolsSDK\DTOs\Product\TailoringUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'imageUrl',
        'position',
    ];

    /**
     * The URL of the image to update.
     */
    public string $imageUrl;
    /**
     * Position in `images` where the image should be moved. Must be between `0` and the total number of images minus `1`.
     * Format: int64
     */
    public int $position;
    /**
     * The `sku` of the tailored ProductVariant or Variant to update.
     */
    public string $sku;
    /**
     * Whether only the staged `images` is updated. If `false`, both the current and staged `images` are updated.
     */
    public bool $staged;
    /**
     * The `id` of the tailored ProductVariant or Variant to update.
     * Format: int64
     */
    public int $variantId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'imageUrl' => is_string($value) ? $this->imageUrl = $value : parent::assignMember($name, $value),
            'position' => is_int($value) ? $this->position = $value : parent::assignMember($name, $value),
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            'variantId' => is_int($value) ? $this->variantId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
