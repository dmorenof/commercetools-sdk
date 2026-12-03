<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Type;

final class ChangeFieldDefinitionOrderAction extends \CommercetoolsSDK\DTOs\Type\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'fieldNames',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Must match the set of `name`s of FieldDefinitions (up to order).
     */
    public \CommercetoolsSDK\Collections\StringCollection $fieldNames;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'fieldNames' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->fieldNames = new \CommercetoolsSDK\Collections\StringCollection($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
