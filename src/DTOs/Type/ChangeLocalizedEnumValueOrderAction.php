<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Type;

final class ChangeLocalizedEnumValueOrderAction extends \CommercetoolsSDK\DTOs\Type\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'fieldName',
        'keys',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * `name` of the [Field Definition](ctp:api:type:FieldDefinition) to update.
     */
    public string $fieldName;
    /**
     * Must match the set of `key`s of the LocalizedEnumValues in the FieldDefinition (up to order).
     */
    public \CommercetoolsSDK\Collections\StringCollection $keys;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'fieldName' => is_string($value) ? $this->fieldName = $value : parent::assignMember($name, $value),
            'keys' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->keys = new \CommercetoolsSDK\Collections\StringCollection($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
