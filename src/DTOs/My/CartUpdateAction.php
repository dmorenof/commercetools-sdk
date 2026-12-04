<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

class CartUpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'MyCartAddDiscountCodeAction' => 'CommercetoolsSDK\\DTOs\\My\\CartAddDiscountCodeAction',
        'MyCartAddItemShippingAddressAction' => 'CommercetoolsSDK\\DTOs\\My\\CartAddItemShippingAddressAction',
        'MyCartAddLineItemAction' => 'CommercetoolsSDK\\DTOs\\My\\CartAddLineItemAction',
        'MyCartAddPaymentAction' => 'CommercetoolsSDK\\DTOs\\My\\CartAddPaymentAction',
        'MyCartApplyDeltaToLineItemShippingDetailsTargetsAction' => 'CommercetoolsSDK\\DTOs\\My\\CartApplyDeltaToLineItemShippingDetailsTargetsAction',
        'MyCartChangeLineItemQuantityAction' => 'CommercetoolsSDK\\DTOs\\My\\CartChangeLineItemQuantityAction',
        'MyCartChangeLineItemsOrderAction' => 'CommercetoolsSDK\\DTOs\\My\\CartChangeLineItemsOrderAction',
        'MyCartChangeTaxModeAction' => 'CommercetoolsSDK\\DTOs\\My\\CartChangeTaxModeAction',
        'MyCartRecalculateAction' => 'CommercetoolsSDK\\DTOs\\My\\CartRecalculateAction',
        'MyCartRemoveDiscountCodeAction' => 'CommercetoolsSDK\\DTOs\\My\\CartRemoveDiscountCodeAction',
        'MyCartRemoveItemShippingAddressAction' => 'CommercetoolsSDK\\DTOs\\My\\CartRemoveItemShippingAddressAction',
        'MyCartRemoveLineItemAction' => 'CommercetoolsSDK\\DTOs\\My\\CartRemoveLineItemAction',
        'MyCartRemovePaymentAction' => 'CommercetoolsSDK\\DTOs\\My\\CartRemovePaymentAction',
        'MyCartSetBillingAddressAction' => 'CommercetoolsSDK\\DTOs\\My\\CartSetBillingAddressAction',
        'MyCartSetBusinessUnitAction' => 'CommercetoolsSDK\\DTOs\\My\\CartSetBusinessUnitAction',
        'MyCartSetCountryAction' => 'CommercetoolsSDK\\DTOs\\My\\CartSetCountryAction',
        'MyCartSetCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\My\\CartSetCustomFieldAction',
        'MyCartSetCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\My\\CartSetCustomTypeAction',
        'MyCartSetCustomerEmailAction' => 'CommercetoolsSDK\\DTOs\\My\\CartSetCustomerEmailAction',
        'MyCartSetDeleteDaysAfterLastModificationAction' => 'CommercetoolsSDK\\DTOs\\My\\CartSetDeleteDaysAfterLastModificationAction',
        'MyCartSetLineItemCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\My\\CartSetLineItemCustomFieldAction',
        'MyCartSetLineItemCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\My\\CartSetLineItemCustomTypeAction',
        'MyCartSetLineItemDistributionChannelAction' => 'CommercetoolsSDK\\DTOs\\My\\CartSetLineItemDistributionChannelAction',
        'MyCartSetLineItemShippingDetailsAction' => 'CommercetoolsSDK\\DTOs\\My\\CartSetLineItemShippingDetailsAction',
        'MyCartSetLineItemSupplyChannelAction' => 'CommercetoolsSDK\\DTOs\\My\\CartSetLineItemSupplyChannelAction',
        'MyCartSetLocaleAction' => 'CommercetoolsSDK\\DTOs\\My\\CartSetLocaleAction',
        'MyCartSetShippingAddressAction' => 'CommercetoolsSDK\\DTOs\\My\\CartSetShippingAddressAction',
        'MyCartSetShippingMethodAction' => 'CommercetoolsSDK\\DTOs\\My\\CartSetShippingMethodAction',
        'MyCartUpdateItemShippingAddressAction' => 'CommercetoolsSDK\\DTOs\\My\\CartUpdateItemShippingAddressAction',
        'addDiscountCode' => 'CommercetoolsSDK\\DTOs\\My\\CartAddDiscountCodeAction',
        'addItemShippingAddress' => 'CommercetoolsSDK\\DTOs\\My\\CartAddItemShippingAddressAction',
        'addLineItem' => 'CommercetoolsSDK\\DTOs\\My\\CartAddLineItemAction',
        'addPayment' => 'CommercetoolsSDK\\DTOs\\My\\CartAddPaymentAction',
        'applyDeltaToLineItemShippingDetailsTargets' => 'CommercetoolsSDK\\DTOs\\My\\CartApplyDeltaToLineItemShippingDetailsTargetsAction',
        'changeLineItemQuantity' => 'CommercetoolsSDK\\DTOs\\My\\CartChangeLineItemQuantityAction',
        'changeLineItemsOrder' => 'CommercetoolsSDK\\DTOs\\My\\CartChangeLineItemsOrderAction',
        'changeTaxMode' => 'CommercetoolsSDK\\DTOs\\My\\CartChangeTaxModeAction',
        'recalculate' => 'CommercetoolsSDK\\DTOs\\My\\CartRecalculateAction',
        'removeDiscountCode' => 'CommercetoolsSDK\\DTOs\\My\\CartRemoveDiscountCodeAction',
        'removeItemShippingAddress' => 'CommercetoolsSDK\\DTOs\\My\\CartRemoveItemShippingAddressAction',
        'removeLineItem' => 'CommercetoolsSDK\\DTOs\\My\\CartRemoveLineItemAction',
        'removePayment' => 'CommercetoolsSDK\\DTOs\\My\\CartRemovePaymentAction',
        'setBillingAddress' => 'CommercetoolsSDK\\DTOs\\My\\CartSetBillingAddressAction',
        'setBusinessUnit' => 'CommercetoolsSDK\\DTOs\\My\\CartSetBusinessUnitAction',
        'setCountry' => 'CommercetoolsSDK\\DTOs\\My\\CartSetCountryAction',
        'setCustomField' => 'CommercetoolsSDK\\DTOs\\My\\CartSetCustomFieldAction',
        'setCustomType' => 'CommercetoolsSDK\\DTOs\\My\\CartSetCustomTypeAction',
        'setCustomerEmail' => 'CommercetoolsSDK\\DTOs\\My\\CartSetCustomerEmailAction',
        'setDeleteDaysAfterLastModification' => 'CommercetoolsSDK\\DTOs\\My\\CartSetDeleteDaysAfterLastModificationAction',
        'setLineItemCustomField' => 'CommercetoolsSDK\\DTOs\\My\\CartSetLineItemCustomFieldAction',
        'setLineItemCustomType' => 'CommercetoolsSDK\\DTOs\\My\\CartSetLineItemCustomTypeAction',
        'setLineItemDistributionChannel' => 'CommercetoolsSDK\\DTOs\\My\\CartSetLineItemDistributionChannelAction',
        'setLineItemShippingDetails' => 'CommercetoolsSDK\\DTOs\\My\\CartSetLineItemShippingDetailsAction',
        'setLineItemSupplyChannel' => 'CommercetoolsSDK\\DTOs\\My\\CartSetLineItemSupplyChannelAction',
        'setLocale' => 'CommercetoolsSDK\\DTOs\\My\\CartSetLocaleAction',
        'setShippingAddress' => 'CommercetoolsSDK\\DTOs\\My\\CartSetShippingAddressAction',
        'setShippingMethod' => 'CommercetoolsSDK\\DTOs\\My\\CartSetShippingMethodAction',
        'updateItemShippingAddress' => 'CommercetoolsSDK\\DTOs\\My\\CartUpdateItemShippingAddressAction',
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
