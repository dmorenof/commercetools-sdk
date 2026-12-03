<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class ScoreTier extends \CommercetoolsSDK\DTOs\ShippingRatePriceTier
{
    public const array REQUIRED_FIELDS = [
        'score',
        'type',
    ];

    protected const array VALIDATION = [
        'score' => [
            'format' => 'int32',
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Appears in response to [Get ShippingMethods for a Cart](ctp:api:endpoint:/{projectKey}/shipping-methods/matching-cart:GET) if the shipping rate matches the search query.
     */
    public bool $isMatching;
    public \CommercetoolsSDK\DTOs\Money $price;
    public \CommercetoolsSDK\DTOs\PriceFunction $priceFunction;
    /**
     * Abstract value for categorizing a Cart. The range starts at `0`. The default price covers `0`, tiers start at `1`. See [Tiered shipping rates](/api/shipping-delivery-apis-overview#tiered-shipping-rates) for details and examples.
     * Format: int32
     */
    public int $score {
        set {
            $this->assigning('score', $value);
            $this->score = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'isMatching' => is_bool($value) ? $this->isMatching = $value : parent::assignMember($name, $value),
            'price' => $value instanceof \stdClass ? $this->price = new \CommercetoolsSDK\DTOs\Money($value) : parent::assignMember($name, $value),
            'priceFunction' => $value instanceof \stdClass ? $this->priceFunction = new \CommercetoolsSDK\DTOs\PriceFunction($value) : parent::assignMember($name, $value),
            'score' => is_int($value) ? $this->score = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
