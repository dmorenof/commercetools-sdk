<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class ValueTier extends \CommercetoolsSDK\DTOs\ShippingRatePriceTier
{
    public const array REQUIRED_FIELDS = [
        'minimumCentAmount',
        'price',
        'type',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Appears in response to [Get ShippingMethods for a Cart](ctp:api:endpoint:/{projectKey}/shipping-methods/matching-cart:GET) if the shipping rate matches the search query.
     */
    public bool $isMatching;
    /**
     * Minimum total price of a Cart for which a shipping rate applies.
     * Format: int64
     */
    public int $minimumCentAmount;
    public \CommercetoolsSDK\DTOs\Money $price;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'isMatching' => is_bool($value) ? $this->isMatching = $value : parent::assignMember($name, $value),
            'minimumCentAmount' => is_int($value) ? $this->minimumCentAmount = $value : parent::assignMember($name, $value),
            'price' => $value instanceof \stdClass ? $this->price = new \CommercetoolsSDK\DTOs\Money($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
