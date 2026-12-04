<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

class DiscountUpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'CartDiscountAddStoreAction' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountAddStoreAction',
        'CartDiscountChangeCartPredicateAction' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountChangeCartPredicateAction',
        'CartDiscountChangeIsActiveAction' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountChangeIsActiveAction',
        'CartDiscountChangeNameAction' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountChangeNameAction',
        'CartDiscountChangeRequiresDiscountCodeAction' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountChangeRequiresDiscountCodeAction',
        'CartDiscountChangeSortOrderAction' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountChangeSortOrderAction',
        'CartDiscountChangeStackingModeAction' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountChangeStackingModeAction',
        'CartDiscountChangeTargetAction' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountChangeTargetAction',
        'CartDiscountChangeValueAction' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountChangeValueAction',
        'CartDiscountRemoveStoreAction' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountRemoveStoreAction',
        'CartDiscountSetCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountSetCustomFieldAction',
        'CartDiscountSetCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountSetCustomTypeAction',
        'CartDiscountSetDescriptionAction' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountSetDescriptionAction',
        'CartDiscountSetDiscountGroupAction' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountSetDiscountGroupAction',
        'CartDiscountSetKeyAction' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountSetKeyAction',
        'CartDiscountSetRecurringOrderScopeAction' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountSetRecurringOrderScopeAction',
        'CartDiscountSetStoresAction' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountSetStoresAction',
        'CartDiscountSetValidFromAction' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountSetValidFromAction',
        'CartDiscountSetValidFromAndUntilAction' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountSetValidFromAndUntilAction',
        'CartDiscountSetValidUntilAction' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountSetValidUntilAction',
        'addStore' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountAddStoreAction',
        'changeCartPredicate' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountChangeCartPredicateAction',
        'changeIsActive' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountChangeIsActiveAction',
        'changeName' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountChangeNameAction',
        'changeRequiresDiscountCode' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountChangeRequiresDiscountCodeAction',
        'changeSortOrder' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountChangeSortOrderAction',
        'changeStackingMode' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountChangeStackingModeAction',
        'changeTarget' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountChangeTargetAction',
        'changeValue' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountChangeValueAction',
        'removeStore' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountRemoveStoreAction',
        'setCustomField' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountSetCustomFieldAction',
        'setCustomType' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountSetCustomTypeAction',
        'setDescription' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountSetDescriptionAction',
        'setDiscountGroup' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountSetDiscountGroupAction',
        'setKey' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountSetKeyAction',
        'setRecurringOrderScope' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountSetRecurringOrderScopeAction',
        'setStores' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountSetStoresAction',
        'setValidFrom' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountSetValidFromAction',
        'setValidFromAndUntil' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountSetValidFromAndUntilAction',
        'setValidUntil' => 'CommercetoolsSDK\\DTOs\\Cart\\DiscountSetValidUntilAction',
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
