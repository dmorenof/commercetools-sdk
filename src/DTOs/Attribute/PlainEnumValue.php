<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Attribute;

/**
 * A plain enum value must be unique within the enum, else a [DuplicateEnumValues](ctp:api:type:DuplicateEnumValuesError) error is returned.
 */
final class PlainEnumValue extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'key',
        'label',
    ];

    /**
     * Key of the value used as a programmatic identifier, for example in facets & filters.
     */
    public string $key;
    /**
     * Descriptive label of the value.
     */
    public string $label;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'label' => is_string($value) ? $this->label = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
