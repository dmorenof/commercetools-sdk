<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Type;

final class RemoveFieldDefinitionAction extends \CommercetoolsSDK\DTOs\Type\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'fieldName',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * `name` of the [FieldDefinition](ctp:api:type:FieldDefinition) to remove.
     * The removal of a FieldDefinition deletes [asynchronously](/api/general-concepts#eventual-consistency) all Custom Fields using the FieldDefinition as well.
     */
    public string $fieldName;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'fieldName' => is_string($value) ? $this->fieldName = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
