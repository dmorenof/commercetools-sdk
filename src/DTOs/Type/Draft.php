<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Type;

final class Draft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'key',
        'name',
        'resourceTypeIds',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    public \CommercetoolsSDK\DTOs\LocalizedString $description;
    /**
     * Defines Custom Fields.
     */
    public \CommercetoolsSDK\Collections\Type\FieldDefinitionsCollection $fieldDefinitions;
    /**
     * User-defined unique identifier for the Type.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    /**
     * Resources and/or data types for which the Type is defined.
     */
    public \CommercetoolsSDK\Collections\Type\TypeIdsCollection $resourceTypeIds;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'fieldDefinitions' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->fieldDefinitions = new \CommercetoolsSDK\Collections\Type\FieldDefinitionsCollection(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Field\Definition::class)) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
