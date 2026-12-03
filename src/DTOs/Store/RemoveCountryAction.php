<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

final class RemoveCountryAction extends \CommercetoolsSDK\DTOs\Store\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'country',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Store\Country $country;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'country' => $value instanceof \stdClass ? $this->country = new \CommercetoolsSDK\DTOs\Store\Country($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
