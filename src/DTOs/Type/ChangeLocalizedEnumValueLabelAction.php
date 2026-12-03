<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Type;

final class ChangeLocalizedEnumValueLabelAction extends \CommercetoolsSDK\DTOs\Type\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'fieldName',
        'value',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * `name` of the [FieldDefinition](ctp:api:type:FieldDefinition) to update.
     */
    public string $fieldName;
    public \CommercetoolsSDK\DTOs\Custom\FieldLocalizedEnumValue $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'fieldName' => is_string($value) ? $this->fieldName = $value : parent::assignMember($name, $value),
            'value' => $value instanceof \stdClass ? $this->value = new \CommercetoolsSDK\DTOs\Custom\FieldLocalizedEnumValue($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
