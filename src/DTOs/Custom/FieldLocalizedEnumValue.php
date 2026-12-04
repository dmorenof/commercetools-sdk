<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Custom;

/**
 * Defines an allowed value of a [CustomFieldLocalizedEnumType](ctp:api:type:CustomFieldLocalizedEnumType) field.
 */
final class FieldLocalizedEnumValue extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'key',
        'label',
    ];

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
