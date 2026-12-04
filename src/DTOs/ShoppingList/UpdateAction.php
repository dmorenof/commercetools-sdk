<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\ShoppingList;

class UpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'ShoppingListAddLineItemAction' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\AddLineItemAction',
        'ShoppingListAddTextLineItemAction' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\AddTextLineItemAction',
        'ShoppingListChangeLineItemQuantityAction' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\ChangeLineItemQuantityAction',
        'ShoppingListChangeLineItemsOrderAction' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\ChangeLineItemsOrderAction',
        'ShoppingListChangeNameAction' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\ChangeNameAction',
        'ShoppingListChangeTextLineItemNameAction' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\ChangeTextLineItemNameAction',
        'ShoppingListChangeTextLineItemQuantityAction' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\ChangeTextLineItemQuantityAction',
        'ShoppingListChangeTextLineItemsOrderAction' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\ChangeTextLineItemsOrderAction',
        'ShoppingListRemoveLineItemAction' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\RemoveLineItemAction',
        'ShoppingListRemoveTextLineItemAction' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\RemoveTextLineItemAction',
        'ShoppingListSetAnonymousIdAction' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\SetAnonymousIdAction',
        'ShoppingListSetBusinessUnitAction' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\SetBusinessUnitAction',
        'ShoppingListSetCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\SetCustomFieldAction',
        'ShoppingListSetCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\SetCustomTypeAction',
        'ShoppingListSetCustomerAction' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\SetCustomerAction',
        'ShoppingListSetDeleteDaysAfterLastModificationAction' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\SetDeleteDaysAfterLastModificationAction',
        'ShoppingListSetDescriptionAction' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\SetDescriptionAction',
        'ShoppingListSetKeyAction' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\SetKeyAction',
        'ShoppingListSetLineItemCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\SetLineItemCustomFieldAction',
        'ShoppingListSetLineItemCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\SetLineItemCustomTypeAction',
        'ShoppingListSetSlugAction' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\SetSlugAction',
        'ShoppingListSetStoreAction' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\SetStoreAction',
        'ShoppingListSetTextLineItemCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\SetTextLineItemCustomFieldAction',
        'ShoppingListSetTextLineItemCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\SetTextLineItemCustomTypeAction',
        'ShoppingListSetTextLineItemDescriptionAction' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\SetTextLineItemDescriptionAction',
        'addLineItem' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\AddLineItemAction',
        'addTextLineItem' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\AddTextLineItemAction',
        'changeLineItemQuantity' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\ChangeLineItemQuantityAction',
        'changeLineItemsOrder' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\ChangeLineItemsOrderAction',
        'changeName' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\ChangeNameAction',
        'changeTextLineItemName' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\ChangeTextLineItemNameAction',
        'changeTextLineItemQuantity' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\ChangeTextLineItemQuantityAction',
        'changeTextLineItemsOrder' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\ChangeTextLineItemsOrderAction',
        'removeLineItem' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\RemoveLineItemAction',
        'removeTextLineItem' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\RemoveTextLineItemAction',
        'setAnonymousId' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\SetAnonymousIdAction',
        'setBusinessUnit' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\SetBusinessUnitAction',
        'setCustomField' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\SetCustomFieldAction',
        'setCustomType' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\SetCustomTypeAction',
        'setCustomer' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\SetCustomerAction',
        'setDeleteDaysAfterLastModification' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\SetDeleteDaysAfterLastModificationAction',
        'setDescription' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\SetDescriptionAction',
        'setKey' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\SetKeyAction',
        'setLineItemCustomField' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\SetLineItemCustomFieldAction',
        'setLineItemCustomType' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\SetLineItemCustomTypeAction',
        'setSlug' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\SetSlugAction',
        'setStore' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\SetStoreAction',
        'setTextLineItemCustomField' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\SetTextLineItemCustomFieldAction',
        'setTextLineItemCustomType' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\SetTextLineItemCustomTypeAction',
        'setTextLineItemDescription' => 'CommercetoolsSDK\\DTOs\\ShoppingList\\SetTextLineItemDescriptionAction',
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
