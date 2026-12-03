<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class TailoringSetImageLabelAction extends \CommercetoolsSDK\DTOs\Product\TailoringUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'imageUrl',
    ];

    /**
     * The URL of the image to set the label.
     */
    public string $imageUrl;
    /**
     * Value to set. If omitted, any existing value is removed.
     */
    public string $label;
    /**
     * The `sku` of the tailored ProductVariant or Variant to update.
     */
    public string $sku;
    /**
     * Whether only the staged image is updated. If `false`, both the current and staged image is updated.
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
            'label' => is_string($value) ? $this->label = $value : parent::assignMember($name, $value),
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            'variantId' => is_int($value) ? $this->variantId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
