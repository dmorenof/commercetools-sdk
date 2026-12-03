<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class TailoringImageAddedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'image',
        'lastModifiedAt',
        'product',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'store',
        'type',
        'variantId',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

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
