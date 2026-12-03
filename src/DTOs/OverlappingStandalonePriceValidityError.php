<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class OverlappingStandalonePriceValidityError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'conflictingStandalonePrice',
        'currency',
        'message',
        'sku',
    ];

    public \CommercetoolsSDK\DTOs\Channel\ResourceIdentifier $channel;
    public \CommercetoolsSDK\DTOs\StandalonePrice\Reference $conflictingStandalonePrice;
    /**
     * Date and time (UTC) from which the conflicting Standalone Price is valid.
     * Format: date-time
     */
    public string $conflictingValidFrom;
    /**
     * Date and time (UTC) until which the conflicting Standalone Price is valid.
     * Format: date-time
     */
    public string $conflictingValidUntil;
    /**
     * Two-digit country code as per [ISO 3166-1 alpha-2](https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2).
     */
    public string $country;
    /**
     * A currency code compliant with [ISO 4217](https://en.wikipedia.org/wiki/ISO_4217) or a [non-standard currency](ctp:api:type:NonStandardCurrency).
     */
    public string $currency;
    public \CommercetoolsSDK\DTOs\Customer\GroupResourceIdentifier $customerGroup;
    /**
     * SKU of the [ProductVariant](ctp:api:type:ProductVariant) to which the conflicting Standalone Price is associated.
     */
    public string $sku;
    /**
     * Date and time (UTC) from which the Standalone Price is valid.
     * Format: date-time
     */
    public string $validFrom;
    /**
     * Date and time (UTC) until which the Standalone Price is valid.
     * Format: date-time
     */
    public string $validUntil;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'conflictingValidFrom' => is_string($value) ? $this->conflictingValidFrom = $value : parent::assignMember($name, $value),
            'conflictingValidUntil' => is_string($value) ? $this->conflictingValidUntil = $value : parent::assignMember($name, $value),
            'country' => is_string($value) ? $this->country = $value : parent::assignMember($name, $value),
            'currency' => is_string($value) ? $this->currency = $value : parent::assignMember($name, $value),
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            'validFrom' => is_string($value) ? $this->validFrom = $value : parent::assignMember($name, $value),
            'validUntil' => is_string($value) ? $this->validUntil = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
