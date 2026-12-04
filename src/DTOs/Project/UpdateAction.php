<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Project;

class UpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'ProjectChangeBusinessUnitSearchStatusAction' => 'CommercetoolsSDK\\DTOs\\Project\\ChangeBusinessUnitSearchStatusAction',
        'ProjectChangeBusinessUnitStatusOnCreationAction' => 'CommercetoolsSDK\\DTOs\\Project\\ChangeBusinessUnitStatusOnCreationAction',
        'ProjectChangeCartsConfigurationAction' => 'CommercetoolsSDK\\DTOs\\Project\\ChangeCartsConfigurationAction',
        'ProjectChangeCountriesAction' => 'CommercetoolsSDK\\DTOs\\Project\\ChangeCountriesAction',
        'ProjectChangeCountryTaxRateFallbackEnabledAction' => 'CommercetoolsSDK\\DTOs\\Project\\ChangeCountryTaxRateFallbackEnabledAction',
        'ProjectChangeCurrenciesAction' => 'CommercetoolsSDK\\DTOs\\Project\\ChangeCurrenciesAction',
        'ProjectChangeCustomerSearchStatusAction' => 'CommercetoolsSDK\\DTOs\\Project\\ChangeCustomerSearchStatusAction',
        'ProjectChangeLanguagesAction' => 'CommercetoolsSDK\\DTOs\\Project\\ChangeLanguagesAction',
        'ProjectChangeMessagesConfigurationAction' => 'CommercetoolsSDK\\DTOs\\Project\\ChangeMessagesConfigurationAction',
        'ProjectChangeMessagesEnabledAction' => 'CommercetoolsSDK\\DTOs\\Project\\ChangeMessagesEnabledAction',
        'ProjectChangeNameAction' => 'CommercetoolsSDK\\DTOs\\Project\\ChangeNameAction',
        'ProjectChangeOrderSearchStatusAction' => 'CommercetoolsSDK\\DTOs\\Project\\ChangeOrderSearchStatusAction',
        'ProjectChangePriceRoundingModeAction' => 'CommercetoolsSDK\\DTOs\\Project\\ChangePriceRoundingModeAction',
        'ProjectChangeProductSearchIndexingEnabledAction' => 'CommercetoolsSDK\\DTOs\\Project\\ChangeProductSearchIndexingEnabledAction',
        'ProjectChangeShoppingListsConfigurationAction' => 'CommercetoolsSDK\\DTOs\\Project\\ChangeShoppingListsConfigurationAction',
        'ProjectChangeTaxRoundingModeAction' => 'CommercetoolsSDK\\DTOs\\Project\\ChangeTaxRoundingModeAction',
        'ProjectSetBusinessUnitAssociateRoleOnCreationAction' => 'CommercetoolsSDK\\DTOs\\Project\\SetBusinessUnitAssociateRoleOnCreationAction',
        'ProjectSetDiscountsConfigurationAction' => 'CommercetoolsSDK\\DTOs\\Project\\SetDiscountsConfigurationAction',
        'ProjectSetExternalOAuthAction' => 'CommercetoolsSDK\\DTOs\\Project\\SetExternalOAuthAction',
        'ProjectSetProductCatalogModelAction' => 'CommercetoolsSDK\\DTOs\\Project\\SetProductCatalogModelAction',
        'ProjectSetReleaseExpiredReservationsAction' => 'CommercetoolsSDK\\DTOs\\Project\\SetReleaseExpiredReservationsAction',
        'ProjectSetReservationExpirationInMinutesAction' => 'CommercetoolsSDK\\DTOs\\Project\\SetReservationExpirationInMinutesAction',
        'ProjectSetShippingRateInputTypeAction' => 'CommercetoolsSDK\\DTOs\\Project\\SetShippingRateInputTypeAction',
        'changeBusinessUnitSearchStatus' => 'CommercetoolsSDK\\DTOs\\Project\\ChangeBusinessUnitSearchStatusAction',
        'changeCartsConfiguration' => 'CommercetoolsSDK\\DTOs\\Project\\ChangeCartsConfigurationAction',
        'changeCountries' => 'CommercetoolsSDK\\DTOs\\Project\\ChangeCountriesAction',
        'changeCountryTaxRateFallbackEnabled' => 'CommercetoolsSDK\\DTOs\\Project\\ChangeCountryTaxRateFallbackEnabledAction',
        'changeCurrencies' => 'CommercetoolsSDK\\DTOs\\Project\\ChangeCurrenciesAction',
        'changeCustomerSearchStatus' => 'CommercetoolsSDK\\DTOs\\Project\\ChangeCustomerSearchStatusAction',
        'changeLanguages' => 'CommercetoolsSDK\\DTOs\\Project\\ChangeLanguagesAction',
        'changeMessagesConfiguration' => 'CommercetoolsSDK\\DTOs\\Project\\ChangeMessagesConfigurationAction',
        'changeMessagesEnabled' => 'CommercetoolsSDK\\DTOs\\Project\\ChangeMessagesEnabledAction',
        'changeMyBusinessUnitStatusOnCreation' => 'CommercetoolsSDK\\DTOs\\Project\\ChangeBusinessUnitStatusOnCreationAction',
        'changeName' => 'CommercetoolsSDK\\DTOs\\Project\\ChangeNameAction',
        'changeOrderSearchStatus' => 'CommercetoolsSDK\\DTOs\\Project\\ChangeOrderSearchStatusAction',
        'changePriceRoundingMode' => 'CommercetoolsSDK\\DTOs\\Project\\ChangePriceRoundingModeAction',
        'changeProductSearchIndexingEnabled' => 'CommercetoolsSDK\\DTOs\\Project\\ChangeProductSearchIndexingEnabledAction',
        'changeShoppingListsConfiguration' => 'CommercetoolsSDK\\DTOs\\Project\\ChangeShoppingListsConfigurationAction',
        'changeTaxRoundingMode' => 'CommercetoolsSDK\\DTOs\\Project\\ChangeTaxRoundingModeAction',
        'setDiscountsConfiguration' => 'CommercetoolsSDK\\DTOs\\Project\\SetDiscountsConfigurationAction',
        'setExternalOAuth' => 'CommercetoolsSDK\\DTOs\\Project\\SetExternalOAuthAction',
        'setMyBusinessUnitAssociateRoleOnCreation' => 'CommercetoolsSDK\\DTOs\\Project\\SetBusinessUnitAssociateRoleOnCreationAction',
        'setProductCatalogModel' => 'CommercetoolsSDK\\DTOs\\Project\\SetProductCatalogModelAction',
        'setReleaseExpiredReservations' => 'CommercetoolsSDK\\DTOs\\Project\\SetReleaseExpiredReservationsAction',
        'setReservationExpirationInMinutes' => 'CommercetoolsSDK\\DTOs\\Project\\SetReservationExpirationInMinutesAction',
        'setShippingRateInputType' => 'CommercetoolsSDK\\DTOs\\Project\\SetShippingRateInputTypeAction',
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
