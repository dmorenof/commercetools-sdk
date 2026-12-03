<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class TailoringImageAddedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'image',
        'product',
        'store',
        'type',
        'variantId',
    ];

    public \CommercetoolsSDK\DTOs\Image $image;
    public \CommercetoolsSDK\DTOs\Product\Reference $product;
    /**
     * `key` of the tailored Product.
     */
    public string $productKey;
    public \CommercetoolsSDK\DTOs\Store\KeyReference $store;
    /**
     * `id` of the tailored [ProductVariant](ctp:api:type:ProductVariant).
     * Format: int64
     */
    public int $variantId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'image' => $value instanceof \stdClass ? $this->image = new \CommercetoolsSDK\DTOs\Image($value) : parent::assignMember($name, $value),
            'productKey' => is_string($value) ? $this->productKey = $value : parent::assignMember($name, $value),
            'store' => $value instanceof \stdClass ? $this->store = new \CommercetoolsSDK\DTOs\Store\KeyReference($value) : parent::assignMember($name, $value),
            'variantId' => is_int($value) ? $this->variantId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
