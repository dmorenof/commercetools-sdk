<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class OverlappingPriceValidityError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'conflictingPrice',
        'currency',
        'message',
    ];

    public \CommercetoolsSDK\DTOs\Channel\ResourceIdentifier $channel;
    /**
     * Unique identifier of the conflicting Embedded Price.
     */
    public string $conflictingPrice;
    /**
     * Date and time (UTC) from which the conflicting Embedded Price is valid.
     * Format: date-time
     */
    public string $conflictingValidFrom;
    /**
     * Date and time (UTC) until which the conflicting Embedded Price is valid.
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
     * Date and time (UTC) from which the Embedded Price is valid.
     * Format: date-time
     */
    public string $validFrom;
    /**
     * Date and time (UTC) until which the Embedded Price is valid.
     * Format: date-time
     */
    public string $validUntil;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'conflictingPrice' => is_string($value) ? $this->conflictingPrice = $value : parent::assignMember($name, $value),
            'conflictingValidFrom' => is_string($value) ? $this->conflictingValidFrom = $value : parent::assignMember($name, $value),
            'conflictingValidUntil' => is_string($value) ? $this->conflictingValidUntil = $value : parent::assignMember($name, $value),
            'country' => is_string($value) ? $this->country = $value : parent::assignMember($name, $value),
            'currency' => is_string($value) ? $this->currency = $value : parent::assignMember($name, $value),
            'validFrom' => is_string($value) ? $this->validFrom = $value : parent::assignMember($name, $value),
            'validUntil' => is_string($value) ? $this->validUntil = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
