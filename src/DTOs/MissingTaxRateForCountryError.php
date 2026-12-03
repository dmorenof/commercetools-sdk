<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class MissingTaxRateForCountryError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'message',
        'taxCategoryId',
    ];

    /**
     * Two-digit country code as per [ISO 3166-1 alpha-2](https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2).
     */
    public string $country;
    /**
     * State within the country, such as Texas in the United States.
     */
    public string $state;
    /**
     * Unique identifier of the [TaxCategory](ctp:api:type:TaxCategory).
     */
    public string $taxCategoryId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'country' => is_string($value) ? $this->country = $value : parent::assignMember($name, $value),
            'state' => is_string($value) ? $this->state = $value : parent::assignMember($name, $value),
            'taxCategoryId' => is_string($value) ? $this->taxCategoryId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
