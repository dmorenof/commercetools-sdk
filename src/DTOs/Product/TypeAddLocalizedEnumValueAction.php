<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class TypeAddLocalizedEnumValueAction extends \CommercetoolsSDK\DTOs\Product\TypeUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'attributeName',
        'value',
    ];

    protected const array VALIDATION = [
        'attributeName' => [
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
    public \CommercetoolsSDK\DTOs\Attribute\LocalizedEnumValue $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'attributeName' => is_string($value) ? $this->attributeName = $value : parent::assignMember($name, $value),
            'value' => $value instanceof \stdClass ? $this->value = new \CommercetoolsSDK\DTOs\Attribute\LocalizedEnumValue($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
