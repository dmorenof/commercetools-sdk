<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class TypeChangeAttributeNameAction extends \CommercetoolsSDK\DTOs\Product\TypeUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'attributeName',
        'newAttributeName',
    ];

    protected const array VALIDATION = [
        'attributeName' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
        'newAttributeName' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Name of the AttributeDefinition to update.
     */
    public string $attributeName {
        set {
            $this->assigning('attributeName', $value);
            $this->attributeName = $value;
        }
    }
    /**
     * New user-defined name of the Attribute that must be unique within the ProductType.
     *
     * To use the same `name` in multiple ProductTypes, each AttributeDefinition must have the same `type`; otherwise, an [AttributeDefinitionTypeConflict](ctp:api:type:AttributeDefinitionTypeConflictError) error is returned.
     * For `enum` or `lenum` Types and sets of these AttributeTypes, the enum values can be different for each ProductType.
     */
    public string $newAttributeName {
        set {
            $this->assigning('newAttributeName', $value);
            $this->newAttributeName = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'attributeName' => is_string($value) ? $this->attributeName = $value : parent::assignMember($name, $value),
            'newAttributeName' => is_string($value) ? $this->newAttributeName = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
