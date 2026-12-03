<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class PriceCustomFieldsRemovedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'priceId',
        'staged',
        'type',
        'variantId',
    ];

    /**
     * Unique identifier of the [Price](ctp:api:type:Price) from which the Custom Type was removed.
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
            'priceId' => is_string($value) ? $this->priceId = $value : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            'variantId' => is_int($value) ? $this->variantId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
