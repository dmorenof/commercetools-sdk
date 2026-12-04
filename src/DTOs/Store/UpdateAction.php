<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

class UpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'StoreAddCountryAction' => 'CommercetoolsSDK\\DTOs\\Store\\AddCountryAction',
        'StoreAddDistributionChannelAction' => 'CommercetoolsSDK\\DTOs\\Store\\AddDistributionChannelAction',
        'StoreAddProductSelectionAction' => 'CommercetoolsSDK\\DTOs\\Store\\AddProductSelectionAction',
        'StoreAddSupplyChannelAction' => 'CommercetoolsSDK\\DTOs\\Store\\AddSupplyChannelAction',
        'StoreChangeProductSelectionAction' => 'CommercetoolsSDK\\DTOs\\Store\\ChangeProductSelectionAction',
        'StoreRemoveCountryAction' => 'CommercetoolsSDK\\DTOs\\Store\\RemoveCountryAction',
        'StoreRemoveDistributionChannelAction' => 'CommercetoolsSDK\\DTOs\\Store\\RemoveDistributionChannelAction',
        'StoreRemoveProductSelectionAction' => 'CommercetoolsSDK\\DTOs\\Store\\RemoveProductSelectionAction',
        'StoreRemoveSupplyChannelAction' => 'CommercetoolsSDK\\DTOs\\Store\\RemoveSupplyChannelAction',
        'StoreSetCheckoutUrlTemplateAction' => 'CommercetoolsSDK\\DTOs\\Store\\SetCheckoutUrlTemplateAction',
        'StoreSetContactUrlAction' => 'CommercetoolsSDK\\DTOs\\Store\\SetContactUrlAction',
        'StoreSetCookiePolicyUrlAction' => 'CommercetoolsSDK\\DTOs\\Store\\SetCookiePolicyUrlAction',
        'StoreSetCountriesAction' => 'CommercetoolsSDK\\DTOs\\Store\\SetCountriesAction',
        'StoreSetCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\Store\\SetCustomFieldAction',
        'StoreSetCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\Store\\SetCustomTypeAction',
        'StoreSetDistributionChannelsAction' => 'CommercetoolsSDK\\DTOs\\Store\\SetDistributionChannelsAction',
        'StoreSetFaqUrlAction' => 'CommercetoolsSDK\\DTOs\\Store\\SetFaqUrlAction',
        'StoreSetImprintUrlAction' => 'CommercetoolsSDK\\DTOs\\Store\\SetImprintUrlAction',
        'StoreSetLanguagesAction' => 'CommercetoolsSDK\\DTOs\\Store\\SetLanguagesAction',
        'StoreSetNameAction' => 'CommercetoolsSDK\\DTOs\\Store\\SetNameAction',
        'StoreSetOrderUrlTemplateAction' => 'CommercetoolsSDK\\DTOs\\Store\\SetOrderUrlTemplateAction',
        'StoreSetPrivacyPolicyUrlAction' => 'CommercetoolsSDK\\DTOs\\Store\\SetPrivacyPolicyUrlAction',
        'StoreSetProductSelectionsAction' => 'CommercetoolsSDK\\DTOs\\Store\\SetProductSelectionsAction',
        'StoreSetRefundPolicyUrlAction' => 'CommercetoolsSDK\\DTOs\\Store\\SetRefundPolicyUrlAction',
        'StoreSetShippingPolicyUrlAction' => 'CommercetoolsSDK\\DTOs\\Store\\SetShippingPolicyUrlAction',
        'StoreSetSupplyChannelsAction' => 'CommercetoolsSDK\\DTOs\\Store\\SetSupplyChannelsAction',
        'StoreSetTermsOfServiceUrlAction' => 'CommercetoolsSDK\\DTOs\\Store\\SetTermsOfServiceUrlAction',
        'addCountry' => 'CommercetoolsSDK\\DTOs\\Store\\AddCountryAction',
        'addDistributionChannel' => 'CommercetoolsSDK\\DTOs\\Store\\AddDistributionChannelAction',
        'addProductSelection' => 'CommercetoolsSDK\\DTOs\\Store\\AddProductSelectionAction',
        'addSupplyChannel' => 'CommercetoolsSDK\\DTOs\\Store\\AddSupplyChannelAction',
        'changeProductSelectionActive' => 'CommercetoolsSDK\\DTOs\\Store\\ChangeProductSelectionAction',
        'removeCountry' => 'CommercetoolsSDK\\DTOs\\Store\\RemoveCountryAction',
        'removeDistributionChannel' => 'CommercetoolsSDK\\DTOs\\Store\\RemoveDistributionChannelAction',
        'removeProductSelection' => 'CommercetoolsSDK\\DTOs\\Store\\RemoveProductSelectionAction',
        'removeSupplyChannel' => 'CommercetoolsSDK\\DTOs\\Store\\RemoveSupplyChannelAction',
        'setCheckoutUrlTemplate' => 'CommercetoolsSDK\\DTOs\\Store\\SetCheckoutUrlTemplateAction',
        'setContactUrl' => 'CommercetoolsSDK\\DTOs\\Store\\SetContactUrlAction',
        'setCookiePolicyUrl' => 'CommercetoolsSDK\\DTOs\\Store\\SetCookiePolicyUrlAction',
        'setCountries' => 'CommercetoolsSDK\\DTOs\\Store\\SetCountriesAction',
        'setCustomField' => 'CommercetoolsSDK\\DTOs\\Store\\SetCustomFieldAction',
        'setCustomType' => 'CommercetoolsSDK\\DTOs\\Store\\SetCustomTypeAction',
        'setDistributionChannels' => 'CommercetoolsSDK\\DTOs\\Store\\SetDistributionChannelsAction',
        'setFaqUrl' => 'CommercetoolsSDK\\DTOs\\Store\\SetFaqUrlAction',
        'setImprintUrl' => 'CommercetoolsSDK\\DTOs\\Store\\SetImprintUrlAction',
        'setLanguages' => 'CommercetoolsSDK\\DTOs\\Store\\SetLanguagesAction',
        'setName' => 'CommercetoolsSDK\\DTOs\\Store\\SetNameAction',
        'setOrderUrlTemplate' => 'CommercetoolsSDK\\DTOs\\Store\\SetOrderUrlTemplateAction',
        'setPrivacyPolicyUrl' => 'CommercetoolsSDK\\DTOs\\Store\\SetPrivacyPolicyUrlAction',
        'setProductSelections' => 'CommercetoolsSDK\\DTOs\\Store\\SetProductSelectionsAction',
        'setRefundPolicyUrl' => 'CommercetoolsSDK\\DTOs\\Store\\SetRefundPolicyUrlAction',
        'setShippingPolicyUrl' => 'CommercetoolsSDK\\DTOs\\Store\\SetShippingPolicyUrlAction',
        'setSupplyChannels' => 'CommercetoolsSDK\\DTOs\\Store\\SetSupplyChannelsAction',
        'setTermsOfServiceUrl' => 'CommercetoolsSDK\\DTOs\\Store\\SetTermsOfServiceUrlAction',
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
