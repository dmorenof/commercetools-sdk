<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class ValidityLockConflictError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'currency',
        'message',
        'sku',
    ];

    public \CommercetoolsSDK\DTOs\Channel\ResourceIdentifier $channel;
    /**
     * Two-digit country code as per [ISO 3166-1 alpha-2](https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2).
     */
    public string $country;
    /**
     * A currency code compliant with [ISO 4217](https://en.wikipedia.org/wiki/ISO_4217) or a [non-standard currency](ctp:api:type:NonStandardCurrency).
     */
    public string $currency;
    public \CommercetoolsSDK\DTOs\Customer\GroupResourceIdentifier $customerGroup;
    public \CommercetoolsSDK\DTOs\RecurrencePolicy\ResourceIdentifier $recurrencePolicy;
    /**
     * SKU for which the modification conflict occurred.
     */
    public string $sku;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'country' => is_string($value) ? $this->country = $value : parent::assignMember($name, $value),
            'currency' => is_string($value) ? $this->currency = $value : parent::assignMember($name, $value),
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
