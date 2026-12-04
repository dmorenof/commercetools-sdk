<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * Scoped Price is contained in a [ProductVariant](ctp:api:type:ProductVariant) which is returned in response to a
 * [Product Projection Search](ctp:api:type:ProductProjectionSearchFilterScopedPrice) request when [Scoped Price Search](/api/pricing-and-discounts-apis-overview#scoped-price-search) is used.
 */
final class ScopedPrice extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'currentValue',
        'id',
        'value',
    ];

    public \CommercetoolsSDK\DTOs\Channel\Reference $channel;
    /**
     * Two-digit country code as per [ISO 3166-1 alpha-2](https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2).
     */
    public string $country;
    public \CommercetoolsSDK\DTOs\TypedMoney $currentValue;
    public \CommercetoolsSDK\DTOs\Custom\Fields $custom;
    public \CommercetoolsSDK\DTOs\Customer\GroupReference $customerGroup;
    public \CommercetoolsSDK\DTOs\Discounted\Price $discounted;
    /**
     * Platform-generated unique identifier of the Price.
     */
    public string $id;
    /**
     * Date and time from which the Price is valid.
     * Format: date-time
     */
    public string $validFrom;
    /**
     * Date and time until which the Price is valid.
     * Format: date-time
     */
    public string $validUntil;
    public \CommercetoolsSDK\DTOs\TypedMoney $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'country' => is_string($value) ? $this->country = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'discounted' => $value instanceof \stdClass ? $this->discounted = new \CommercetoolsSDK\DTOs\Discounted\Price($value) : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'validFrom' => is_string($value) ? $this->validFrom = $value : parent::assignMember($name, $value),
            'validUntil' => is_string($value) ? $this->validUntil = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
