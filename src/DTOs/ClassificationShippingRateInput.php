<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class ClassificationShippingRateInput extends \CommercetoolsSDK\DTOs\ShippingRateInput
{
    public const array REQUIRED_FIELDS = [
        'key',
        'label',
        'type',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Key of the value used as a programmatic identifier.
     */
    public string $key;
    public \CommercetoolsSDK\DTOs\LocalizedString $label;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
