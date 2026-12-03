<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class PriceCustomFieldRemovedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'name',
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

    /**
     * Name of the Custom Field that was removed.
     */
    public string $name;
    /**
     * Unique identifier of the [Price](ctp:api:type:Price) from which the Custom Field was removed.
     */
    public string $priceId;
    /**
     * Whether the update was only applied to the staged [Product Projection](ctp:api:type:ProductProjection).
     */
    public bool $staged;
    /**
     * Unique identifier of the [ProductVariant](ctp:api:type:ProductVariant) to which the Price belongs.
     * Format: int64
     */
    public int $variantId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'priceId' => is_string($value) ? $this->priceId = $value : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            'variantId' => is_int($value) ? $this->variantId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
