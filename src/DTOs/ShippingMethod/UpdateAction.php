<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\ShippingMethod;

class UpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'ShippingMethodAddShippingRateAction' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\AddShippingRateAction',
        'ShippingMethodAddStoreAction' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\AddStoreAction',
        'ShippingMethodAddZoneAction' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\AddZoneAction',
        'ShippingMethodChangeActiveAction' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\ChangeActiveAction',
        'ShippingMethodChangeIsDefaultAction' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\ChangeIsDefaultAction',
        'ShippingMethodChangeNameAction' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\ChangeNameAction',
        'ShippingMethodChangeTaxCategoryAction' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\ChangeTaxCategoryAction',
        'ShippingMethodRemoveShippingRateAction' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\RemoveShippingRateAction',
        'ShippingMethodRemoveStoreAction' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\RemoveStoreAction',
        'ShippingMethodRemoveZoneAction' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\RemoveZoneAction',
        'ShippingMethodSetCarrierAction' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\SetCarrierAction',
        'ShippingMethodSetCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\SetCustomFieldAction',
        'ShippingMethodSetCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\SetCustomTypeAction',
        'ShippingMethodSetDescriptionAction' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\SetDescriptionAction',
        'ShippingMethodSetKeyAction' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\SetKeyAction',
        'ShippingMethodSetLocalizedDescriptionAction' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\SetLocalizedDescriptionAction',
        'ShippingMethodSetLocalizedNameAction' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\SetLocalizedNameAction',
        'ShippingMethodSetPredicateAction' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\SetPredicateAction',
        'ShippingMethodSetStoresAction' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\SetStoresAction',
        'addShippingRate' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\AddShippingRateAction',
        'addStore' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\AddStoreAction',
        'addZone' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\AddZoneAction',
        'changeActive' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\ChangeActiveAction',
        'changeIsDefault' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\ChangeIsDefaultAction',
        'changeName' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\ChangeNameAction',
        'changeTaxCategory' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\ChangeTaxCategoryAction',
        'removeShippingRate' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\RemoveShippingRateAction',
        'removeStore' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\RemoveStoreAction',
        'removeZone' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\RemoveZoneAction',
        'setCarrier' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\SetCarrierAction',
        'setCustomField' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\SetCustomFieldAction',
        'setCustomType' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\SetCustomTypeAction',
        'setDescription' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\SetDescriptionAction',
        'setKey' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\SetKeyAction',
        'setLocalizedDescription' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\SetLocalizedDescriptionAction',
        'setLocalizedName' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\SetLocalizedNameAction',
        'setPredicate' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\SetPredicateAction',
        'setStores' => 'CommercetoolsSDK\\DTOs\\ShippingMethod\\SetStoresAction',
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
