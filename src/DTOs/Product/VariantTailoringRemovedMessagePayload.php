<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class VariantTailoringRemovedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'product',
        'store',
        'type',
        'variant',
        'variantId',
    ];

    public \CommercetoolsSDK\DTOs\Product\Reference $product;
    /**
     * `key` of the tailored Product.
     */
    public string $productKey;
    public \CommercetoolsSDK\DTOs\Store\KeyReference $store;
    public \CommercetoolsSDK\DTOs\Product\VariantTailoring $variant;
    /**
     * `id` of the [ProductVariant](ctp:api:type:ProductVariant) removed from the Tailoring.
     * Format: int64
     */
    public int $variantId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'productKey' => is_string($value) ? $this->productKey = $value : parent::assignMember($name, $value),
            'store' => $value instanceof \stdClass ? $this->store = new \CommercetoolsSDK\DTOs\Store\KeyReference($value) : parent::assignMember($name, $value),
            'variant' => $value instanceof \stdClass ? $this->variant = new \CommercetoolsSDK\DTOs\Product\VariantTailoring($value) : parent::assignMember($name, $value),
            'variantId' => is_int($value) ? $this->variantId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
