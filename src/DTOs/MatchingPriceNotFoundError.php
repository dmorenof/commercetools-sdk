<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class MatchingPriceNotFoundError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'message',
        'productId',
        'variantId',
    ];

    public \CommercetoolsSDK\DTOs\Channel\Reference $channel;
    /**
     * Two-digit country code as per [ISO 3166-1 alpha-2](https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2).
     */
    public string $country;
    /**
     * A currency code compliant with [ISO 4217](https://en.wikipedia.org/wiki/ISO_4217) or a [non-standard currency](ctp:api:type:NonStandardCurrency).
     */
    public string $currency;
    public \CommercetoolsSDK\DTOs\Customer\GroupReference $customerGroup;
    /**
     * Unique identifier of a [Product](ctp:api:type:Product).
     */
    public string $productId;
    /**
     * Unique identifier of a [ProductVariant](ctp:api:type:ProductVariant) in the Product.
     */
    public int $variantId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'country' => is_string($value) ? $this->country = $value : parent::assignMember($name, $value),
            'currency' => is_string($value) ? $this->currency = $value : parent::assignMember($name, $value),
            'productId' => is_string($value) ? $this->productId = $value : parent::assignMember($name, $value),
            'variantId' => is_int($value) ? $this->variantId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
