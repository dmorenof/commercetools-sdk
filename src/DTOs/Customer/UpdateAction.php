<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

class UpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'CustomerAddAddressAction' => 'CommercetoolsSDK\\DTOs\\Customer\\AddAddressAction',
        'CustomerAddBillingAddressIdAction' => 'CommercetoolsSDK\\DTOs\\Customer\\AddBillingAddressIdAction',
        'CustomerAddCustomerGroupAssignmentAction' => 'CommercetoolsSDK\\DTOs\\Customer\\AddCustomerGroupAssignmentAction',
        'CustomerAddShippingAddressIdAction' => 'CommercetoolsSDK\\DTOs\\Customer\\AddShippingAddressIdAction',
        'CustomerAddStoreAction' => 'CommercetoolsSDK\\DTOs\\Customer\\AddStoreAction',
        'CustomerChangeAddressAction' => 'CommercetoolsSDK\\DTOs\\Customer\\ChangeAddressAction',
        'CustomerChangeEmailAction' => 'CommercetoolsSDK\\DTOs\\Customer\\ChangeEmailAction',
        'CustomerRemoveAddressAction' => 'CommercetoolsSDK\\DTOs\\Customer\\RemoveAddressAction',
        'CustomerRemoveBillingAddressIdAction' => 'CommercetoolsSDK\\DTOs\\Customer\\RemoveBillingAddressIdAction',
        'CustomerRemoveCustomerGroupAssignmentAction' => 'CommercetoolsSDK\\DTOs\\Customer\\RemoveCustomerGroupAssignmentAction',
        'CustomerRemoveShippingAddressIdAction' => 'CommercetoolsSDK\\DTOs\\Customer\\RemoveShippingAddressIdAction',
        'CustomerRemoveStoreAction' => 'CommercetoolsSDK\\DTOs\\Customer\\RemoveStoreAction',
        'CustomerSetAddressCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\Customer\\SetAddressCustomFieldAction',
        'CustomerSetAddressCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\Customer\\SetAddressCustomTypeAction',
        'CustomerSetAuthenticationModeAction' => 'CommercetoolsSDK\\DTOs\\Customer\\SetAuthenticationModeAction',
        'CustomerSetCompanyNameAction' => 'CommercetoolsSDK\\DTOs\\Customer\\SetCompanyNameAction',
        'CustomerSetCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\Customer\\SetCustomFieldAction',
        'CustomerSetCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\Customer\\SetCustomTypeAction',
        'CustomerSetCustomerGroupAction' => 'CommercetoolsSDK\\DTOs\\Customer\\SetCustomerGroupAction',
        'CustomerSetCustomerGroupAssignmentsAction' => 'CommercetoolsSDK\\DTOs\\Customer\\SetCustomerGroupAssignmentsAction',
        'CustomerSetCustomerNumberAction' => 'CommercetoolsSDK\\DTOs\\Customer\\SetCustomerNumberAction',
        'CustomerSetDateOfBirthAction' => 'CommercetoolsSDK\\DTOs\\Customer\\SetDateOfBirthAction',
        'CustomerSetDefaultBillingAddressAction' => 'CommercetoolsSDK\\DTOs\\Customer\\SetDefaultBillingAddressAction',
        'CustomerSetDefaultShippingAddressAction' => 'CommercetoolsSDK\\DTOs\\Customer\\SetDefaultShippingAddressAction',
        'CustomerSetExternalIdAction' => 'CommercetoolsSDK\\DTOs\\Customer\\SetExternalIdAction',
        'CustomerSetFirstNameAction' => 'CommercetoolsSDK\\DTOs\\Customer\\SetFirstNameAction',
        'CustomerSetKeyAction' => 'CommercetoolsSDK\\DTOs\\Customer\\SetKeyAction',
        'CustomerSetLastNameAction' => 'CommercetoolsSDK\\DTOs\\Customer\\SetLastNameAction',
        'CustomerSetLocaleAction' => 'CommercetoolsSDK\\DTOs\\Customer\\SetLocaleAction',
        'CustomerSetMiddleNameAction' => 'CommercetoolsSDK\\DTOs\\Customer\\SetMiddleNameAction',
        'CustomerSetSalutationAction' => 'CommercetoolsSDK\\DTOs\\Customer\\SetSalutationAction',
        'CustomerSetStoresAction' => 'CommercetoolsSDK\\DTOs\\Customer\\SetStoresAction',
        'CustomerSetTitleAction' => 'CommercetoolsSDK\\DTOs\\Customer\\SetTitleAction',
        'CustomerSetVatIdAction' => 'CommercetoolsSDK\\DTOs\\Customer\\SetVatIdAction',
        'addAddress' => 'CommercetoolsSDK\\DTOs\\Customer\\AddAddressAction',
        'addBillingAddressId' => 'CommercetoolsSDK\\DTOs\\Customer\\AddBillingAddressIdAction',
        'addCustomerGroupAssignment' => 'CommercetoolsSDK\\DTOs\\Customer\\AddCustomerGroupAssignmentAction',
        'addShippingAddressId' => 'CommercetoolsSDK\\DTOs\\Customer\\AddShippingAddressIdAction',
        'addStore' => 'CommercetoolsSDK\\DTOs\\Customer\\AddStoreAction',
        'changeAddress' => 'CommercetoolsSDK\\DTOs\\Customer\\ChangeAddressAction',
        'changeEmail' => 'CommercetoolsSDK\\DTOs\\Customer\\ChangeEmailAction',
        'removeAddress' => 'CommercetoolsSDK\\DTOs\\Customer\\RemoveAddressAction',
        'removeBillingAddressId' => 'CommercetoolsSDK\\DTOs\\Customer\\RemoveBillingAddressIdAction',
        'removeCustomerGroupAssignment' => 'CommercetoolsSDK\\DTOs\\Customer\\RemoveCustomerGroupAssignmentAction',
        'removeShippingAddressId' => 'CommercetoolsSDK\\DTOs\\Customer\\RemoveShippingAddressIdAction',
        'removeStore' => 'CommercetoolsSDK\\DTOs\\Customer\\RemoveStoreAction',
        'setAddressCustomField' => 'CommercetoolsSDK\\DTOs\\Customer\\SetAddressCustomFieldAction',
        'setAddressCustomType' => 'CommercetoolsSDK\\DTOs\\Customer\\SetAddressCustomTypeAction',
        'setAuthenticationMode' => 'CommercetoolsSDK\\DTOs\\Customer\\SetAuthenticationModeAction',
        'setCompanyName' => 'CommercetoolsSDK\\DTOs\\Customer\\SetCompanyNameAction',
        'setCustomField' => 'CommercetoolsSDK\\DTOs\\Customer\\SetCustomFieldAction',
        'setCustomType' => 'CommercetoolsSDK\\DTOs\\Customer\\SetCustomTypeAction',
        'setCustomerGroup' => 'CommercetoolsSDK\\DTOs\\Customer\\SetCustomerGroupAction',
        'setCustomerGroupAssignments' => 'CommercetoolsSDK\\DTOs\\Customer\\SetCustomerGroupAssignmentsAction',
        'setCustomerNumber' => 'CommercetoolsSDK\\DTOs\\Customer\\SetCustomerNumberAction',
        'setDateOfBirth' => 'CommercetoolsSDK\\DTOs\\Customer\\SetDateOfBirthAction',
        'setDefaultBillingAddress' => 'CommercetoolsSDK\\DTOs\\Customer\\SetDefaultBillingAddressAction',
        'setDefaultShippingAddress' => 'CommercetoolsSDK\\DTOs\\Customer\\SetDefaultShippingAddressAction',
        'setExternalId' => 'CommercetoolsSDK\\DTOs\\Customer\\SetExternalIdAction',
        'setFirstName' => 'CommercetoolsSDK\\DTOs\\Customer\\SetFirstNameAction',
        'setKey' => 'CommercetoolsSDK\\DTOs\\Customer\\SetKeyAction',
        'setLastName' => 'CommercetoolsSDK\\DTOs\\Customer\\SetLastNameAction',
        'setLocale' => 'CommercetoolsSDK\\DTOs\\Customer\\SetLocaleAction',
        'setMiddleName' => 'CommercetoolsSDK\\DTOs\\Customer\\SetMiddleNameAction',
        'setSalutation' => 'CommercetoolsSDK\\DTOs\\Customer\\SetSalutationAction',
        'setStores' => 'CommercetoolsSDK\\DTOs\\Customer\\SetStoresAction',
        'setTitle' => 'CommercetoolsSDK\\DTOs\\Customer\\SetTitleAction',
        'setVatId' => 'CommercetoolsSDK\\DTOs\\Customer\\SetVatIdAction',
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
