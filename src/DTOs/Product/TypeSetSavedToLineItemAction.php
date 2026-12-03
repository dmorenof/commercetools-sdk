<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class TypeSetSavedToLineItemAction extends \CommercetoolsSDK\DTOs\Product\TypeUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'attributeName',
        'savedToLineItem',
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
    /**
     * Whether the Attribute value is copied onto a [LineItem](ctp:api:type:LineItem) when the Product is added to a Cart.
     * See [AttributeDefinition](ctp:api:type:AttributeDefinition) for details.
     *
     * It has no effect if the Attribute already has the given value.
     */
    public bool $savedToLineItem;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'attributeName' => is_string($value) ? $this->attributeName = $value : parent::assignMember($name, $value),
            'savedToLineItem' => is_bool($value) ? $this->savedToLineItem = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
