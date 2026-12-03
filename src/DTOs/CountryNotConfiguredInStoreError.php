<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class CountryNotConfiguredInStoreError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'country',
        'message',
        'storeCountries',
    ];

    /**
     * Two-digit country code as per [ISO 3166-1 alpha-2](https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2).
     */
    public string $country;
    /**
     * Countries configured for the Store.
     */
    public \CommercetoolsSDK\Collections\StringCollection $storeCountries;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'country' => is_string($value) ? $this->country = $value : parent::assignMember($name, $value),
            'storeCountries' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->storeCountries = new \CommercetoolsSDK\Collections\StringCollection($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
