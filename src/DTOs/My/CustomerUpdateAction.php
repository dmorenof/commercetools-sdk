<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

class CustomerUpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'MyCustomerAddAddressAction' => 'CommercetoolsSDK\\DTOs\\My\\CustomerAddAddressAction',
        'MyCustomerAddBillingAddressIdAction' => 'CommercetoolsSDK\\DTOs\\My\\CustomerAddBillingAddressIdAction',
        'MyCustomerAddShippingAddressIdAction' => 'CommercetoolsSDK\\DTOs\\My\\CustomerAddShippingAddressIdAction',
        'MyCustomerChangeAddressAction' => 'CommercetoolsSDK\\DTOs\\My\\CustomerChangeAddressAction',
        'MyCustomerChangeEmailAction' => 'CommercetoolsSDK\\DTOs\\My\\CustomerChangeEmailAction',
        'MyCustomerRemoveAddressAction' => 'CommercetoolsSDK\\DTOs\\My\\CustomerRemoveAddressAction',
        'MyCustomerRemoveBillingAddressIdAction' => 'CommercetoolsSDK\\DTOs\\My\\CustomerRemoveBillingAddressIdAction',
        'MyCustomerRemoveShippingAddressIdAction' => 'CommercetoolsSDK\\DTOs\\My\\CustomerRemoveShippingAddressIdAction',
        'MyCustomerSetCompanyNameAction' => 'CommercetoolsSDK\\DTOs\\My\\CustomerSetCompanyNameAction',
        'MyCustomerSetCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\My\\CustomerSetCustomFieldAction',
        'MyCustomerSetCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\My\\CustomerSetCustomTypeAction',
        'MyCustomerSetDateOfBirthAction' => 'CommercetoolsSDK\\DTOs\\My\\CustomerSetDateOfBirthAction',
        'MyCustomerSetDefaultBillingAddressAction' => 'CommercetoolsSDK\\DTOs\\My\\CustomerSetDefaultBillingAddressAction',
        'MyCustomerSetDefaultShippingAddressAction' => 'CommercetoolsSDK\\DTOs\\My\\CustomerSetDefaultShippingAddressAction',
        'MyCustomerSetFirstNameAction' => 'CommercetoolsSDK\\DTOs\\My\\CustomerSetFirstNameAction',
        'MyCustomerSetLastNameAction' => 'CommercetoolsSDK\\DTOs\\My\\CustomerSetLastNameAction',
        'MyCustomerSetLocaleAction' => 'CommercetoolsSDK\\DTOs\\My\\CustomerSetLocaleAction',
        'MyCustomerSetMiddleNameAction' => 'CommercetoolsSDK\\DTOs\\My\\CustomerSetMiddleNameAction',
        'MyCustomerSetSalutationAction' => 'CommercetoolsSDK\\DTOs\\My\\CustomerSetSalutationAction',
        'MyCustomerSetTitleAction' => 'CommercetoolsSDK\\DTOs\\My\\CustomerSetTitleAction',
        'MyCustomerSetVatIdAction' => 'CommercetoolsSDK\\DTOs\\My\\CustomerSetVatIdAction',
        'addAddress' => 'CommercetoolsSDK\\DTOs\\My\\CustomerAddAddressAction',
        'addBillingAddressId' => 'CommercetoolsSDK\\DTOs\\My\\CustomerAddBillingAddressIdAction',
        'addShippingAddressId' => 'CommercetoolsSDK\\DTOs\\My\\CustomerAddShippingAddressIdAction',
        'changeAddress' => 'CommercetoolsSDK\\DTOs\\My\\CustomerChangeAddressAction',
        'changeEmail' => 'CommercetoolsSDK\\DTOs\\My\\CustomerChangeEmailAction',
        'removeAddress' => 'CommercetoolsSDK\\DTOs\\My\\CustomerRemoveAddressAction',
        'removeBillingAddressId' => 'CommercetoolsSDK\\DTOs\\My\\CustomerRemoveBillingAddressIdAction',
        'removeShippingAddressId' => 'CommercetoolsSDK\\DTOs\\My\\CustomerRemoveShippingAddressIdAction',
        'setCompanyName' => 'CommercetoolsSDK\\DTOs\\My\\CustomerSetCompanyNameAction',
        'setCustomField' => 'CommercetoolsSDK\\DTOs\\My\\CustomerSetCustomFieldAction',
        'setCustomType' => 'CommercetoolsSDK\\DTOs\\My\\CustomerSetCustomTypeAction',
        'setDateOfBirth' => 'CommercetoolsSDK\\DTOs\\My\\CustomerSetDateOfBirthAction',
        'setDefaultBillingAddress' => 'CommercetoolsSDK\\DTOs\\My\\CustomerSetDefaultBillingAddressAction',
        'setDefaultShippingAddress' => 'CommercetoolsSDK\\DTOs\\My\\CustomerSetDefaultShippingAddressAction',
        'setFirstName' => 'CommercetoolsSDK\\DTOs\\My\\CustomerSetFirstNameAction',
        'setLastName' => 'CommercetoolsSDK\\DTOs\\My\\CustomerSetLastNameAction',
        'setLocale' => 'CommercetoolsSDK\\DTOs\\My\\CustomerSetLocaleAction',
        'setMiddleName' => 'CommercetoolsSDK\\DTOs\\My\\CustomerSetMiddleNameAction',
        'setSalutation' => 'CommercetoolsSDK\\DTOs\\My\\CustomerSetSalutationAction',
        'setTitle' => 'CommercetoolsSDK\\DTOs\\My\\CustomerSetTitleAction',
        'setVatId' => 'CommercetoolsSDK\\DTOs\\My\\CustomerSetVatIdAction',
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
