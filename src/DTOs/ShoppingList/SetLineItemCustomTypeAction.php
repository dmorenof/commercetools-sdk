<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\ShoppingList;

final class SetLineItemCustomTypeAction extends \CommercetoolsSDK\DTOs\ShoppingList\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Field\Container $fields;
    /**
     * The `id` of the [ShoppingListLineItem](ctp:api:type:ShoppingListLineItem) to update. Either `lineItemId` or `lineItemKey` is required.
     */
    public string $lineItemId;
    /**
     * The `key` of the [ShoppingListLineItem](ctp:api:type:ShoppingListLineItem) to update. Either `lineItemId` or `lineItemKey` is required.
     */
    public string $lineItemKey;
    public \CommercetoolsSDK\DTOs\Type\ResourceIdentifier $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'lineItemId' => is_string($value) ? $this->lineItemId = $value : parent::assignMember($name, $value),
            'lineItemKey' => is_string($value) ? $this->lineItemKey = $value : parent::assignMember($name, $value),
            'type' => $value instanceof \stdClass ? $this->type = new \CommercetoolsSDK\DTOs\Type\ResourceIdentifier($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
