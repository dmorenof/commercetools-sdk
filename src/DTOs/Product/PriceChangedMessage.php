<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class PriceChangedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'newPrice',
        'oldPrice',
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

    public \CommercetoolsSDK\DTOs\Price $newPrice;
    public \CommercetoolsSDK\DTOs\Price $oldPrice;
    public \CommercetoolsSDK\DTOs\Price $oldStagedPrice;
    /**
     * Whether the update was only applied to the staged [Product Projection](ctp:api:type:ProductProjection).
     */
    public bool $staged;
    /**
     * Unique identifier of the [ProductVariant](ctp:api:type:ProductVariant) for which the Price was changed.
     * Format: int64
     */
    public int $variantId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'newPrice' => $value instanceof \stdClass ? $this->newPrice = new \CommercetoolsSDK\DTOs\Price($value) : parent::assignMember($name, $value),
            'oldPrice' => $value instanceof \stdClass ? $this->oldPrice = new \CommercetoolsSDK\DTOs\Price($value) : parent::assignMember($name, $value),
            'oldStagedPrice' => $value instanceof \stdClass ? $this->oldStagedPrice = new \CommercetoolsSDK\DTOs\Price($value) : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            'variantId' => is_int($value) ? $this->variantId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
