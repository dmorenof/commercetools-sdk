<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class TypeRemoveAttributeDefinitionAction extends \CommercetoolsSDK\DTOs\Product\TypeUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'name',
    ];

    protected const array VALIDATION = [
        'name' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Name of the Attribute to remove.
     */
    public string $name {
        set {
            $this->assigning('name', $value);
            $this->name = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
