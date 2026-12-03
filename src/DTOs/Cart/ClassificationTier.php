<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class ClassificationTier extends \CommercetoolsSDK\DTOs\ShippingRatePriceTier
{
    public const array REQUIRED_FIELDS = [
        'price',
        'type',
        'value',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Appears in response to [Get ShippingMethods for a Cart](ctp:api:endpoint:/{projectKey}/shipping-methods/matching-cart:GET) if the shipping rate matches the search query.
     */
    public bool $isMatching;
    public \CommercetoolsSDK\DTOs\Money $price;
    /**
     * `key` selected from the `values` of the [CartClassificationType](ctp:api:type:CartClassificationType) configured in the Project.
     */
    public string $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'isMatching' => is_bool($value) ? $this->isMatching = $value : parent::assignMember($name, $value),
            'price' => $value instanceof \stdClass ? $this->price = new \CommercetoolsSDK\DTOs\Money($value) : parent::assignMember($name, $value),
            'value' => is_string($value) ? $this->value = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
