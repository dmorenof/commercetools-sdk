<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

class ShoppingListUpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'MyShoppingListAddLineItemAction' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListAddLineItemAction',
        'MyShoppingListAddTextLineItemAction' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListAddTextLineItemAction',
        'MyShoppingListChangeLineItemQuantityAction' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListChangeLineItemQuantityAction',
        'MyShoppingListChangeLineItemsOrderAction' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListChangeLineItemsOrderAction',
        'MyShoppingListChangeNameAction' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListChangeNameAction',
        'MyShoppingListChangeTextLineItemNameAction' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListChangeTextLineItemNameAction',
        'MyShoppingListChangeTextLineItemQuantityAction' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListChangeTextLineItemQuantityAction',
        'MyShoppingListChangeTextLineItemsOrderAction' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListChangeTextLineItemsOrderAction',
        'MyShoppingListRemoveLineItemAction' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListRemoveLineItemAction',
        'MyShoppingListRemoveTextLineItemAction' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListRemoveTextLineItemAction',
        'MyShoppingListSetCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListSetCustomFieldAction',
        'MyShoppingListSetCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListSetCustomTypeAction',
        'MyShoppingListSetDeleteDaysAfterLastModificationAction' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListSetDeleteDaysAfterLastModificationAction',
        'MyShoppingListSetDescriptionAction' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListSetDescriptionAction',
        'MyShoppingListSetLineItemCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListSetLineItemCustomFieldAction',
        'MyShoppingListSetLineItemCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListSetLineItemCustomTypeAction',
        'MyShoppingListSetTextLineItemCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListSetTextLineItemCustomFieldAction',
        'MyShoppingListSetTextLineItemCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListSetTextLineItemCustomTypeAction',
        'MyShoppingListSetTextLineItemDescriptionAction' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListSetTextLineItemDescriptionAction',
        'addLineItem' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListAddLineItemAction',
        'addTextLineItem' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListAddTextLineItemAction',
        'changeLineItemQuantity' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListChangeLineItemQuantityAction',
        'changeLineItemsOrder' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListChangeLineItemsOrderAction',
        'changeName' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListChangeNameAction',
        'changeTextLineItemName' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListChangeTextLineItemNameAction',
        'changeTextLineItemQuantity' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListChangeTextLineItemQuantityAction',
        'changeTextLineItemsOrder' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListChangeTextLineItemsOrderAction',
        'removeLineItem' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListRemoveLineItemAction',
        'removeTextLineItem' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListRemoveTextLineItemAction',
        'setCustomField' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListSetCustomFieldAction',
        'setCustomType' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListSetCustomTypeAction',
        'setDeleteDaysAfterLastModification' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListSetDeleteDaysAfterLastModificationAction',
        'setDescription' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListSetDescriptionAction',
        'setLineItemCustomField' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListSetLineItemCustomFieldAction',
        'setLineItemCustomType' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListSetLineItemCustomTypeAction',
        'setTextLineItemCustomField' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListSetTextLineItemCustomFieldAction',
        'setTextLineItemCustomType' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListSetTextLineItemCustomTypeAction',
        'setTextLineItemDescription' => 'CommercetoolsSDK\\DTOs\\My\\ShoppingListSetTextLineItemDescriptionAction',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public string $action;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'action' => is_string($value) ? $this->action = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
