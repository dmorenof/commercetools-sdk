<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Type;

final class AddFieldDefinitionAction extends \CommercetoolsSDK\DTOs\Type\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'fieldDefinition',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Field\Definition $fieldDefinition;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'fieldDefinition' => $value instanceof \stdClass ? $this->fieldDefinition = new \CommercetoolsSDK\DTOs\Field\Definition($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
