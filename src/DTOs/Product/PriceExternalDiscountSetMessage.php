<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class PriceExternalDiscountSetMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'priceId',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'staged',
        'type',
        'variantId',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Discounted\Price $discounted;
    /**
     * Unique identifier of the [Price](ctp:api:type:Price).
     */
    public string $priceId;
    /**
     * SKU of the [Product Variant](ctp:api:type:ProductVariant) for which Discount was set.
     */
    public string $sku;
    /**
     * Whether the update was only applied to the staged [Product Projection](ctp:api:type:ProductProjection).
     */
    public bool $staged;
    /**
     * Unique identifier of the [Product Variant](ctp:api:type:ProductVariant) for which the Discount was set.
     */
    public int $variantId;
    /**
     * Key of the [Product Variant](ctp:api:type:ProductVariant) for which the Discount was set.
     */
    public string $variantKey;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'discounted' => $value instanceof \stdClass ? $this->discounted = new \CommercetoolsSDK\DTOs\Discounted\Price($value) : parent::assignMember($name, $value),
            'priceId' => is_string($value) ? $this->priceId = $value : parent::assignMember($name, $value),
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            'variantId' => is_int($value) ? $this->variantId = $value : parent::assignMember($name, $value),
            'variantKey' => is_string($value) ? $this->variantKey = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
