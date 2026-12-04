<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

class BusinessUnitUpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'MyBusinessUnitAddAddressAction' => 'CommercetoolsSDK\\DTOs\\My\\BusinessUnitAddAddressAction',
        'MyBusinessUnitAddBillingAddressIdAction' => 'CommercetoolsSDK\\DTOs\\My\\BusinessUnitAddBillingAddressIdAction',
        'MyBusinessUnitAddShippingAddressIdAction' => 'CommercetoolsSDK\\DTOs\\My\\BusinessUnitAddShippingAddressIdAction',
        'MyBusinessUnitChangeAddressAction' => 'CommercetoolsSDK\\DTOs\\My\\BusinessUnitChangeAddressAction',
        'MyBusinessUnitChangeAssociateAction' => 'CommercetoolsSDK\\DTOs\\My\\BusinessUnitChangeAssociateAction',
        'MyBusinessUnitChangeNameAction' => 'CommercetoolsSDK\\DTOs\\My\\BusinessUnitChangeNameAction',
        'MyBusinessUnitChangeParentUnitAction' => 'CommercetoolsSDK\\DTOs\\My\\BusinessUnitChangeParentUnitAction',
        'MyBusinessUnitRemoveAddressAction' => 'CommercetoolsSDK\\DTOs\\My\\BusinessUnitRemoveAddressAction',
        'MyBusinessUnitRemoveAssociateAction' => 'CommercetoolsSDK\\DTOs\\My\\BusinessUnitRemoveAssociateAction',
        'MyBusinessUnitRemoveBillingAddressIdAction' => 'CommercetoolsSDK\\DTOs\\My\\BusinessUnitRemoveBillingAddressIdAction',
        'MyBusinessUnitRemoveShippingAddressIdAction' => 'CommercetoolsSDK\\DTOs\\My\\BusinessUnitRemoveShippingAddressIdAction',
        'MyBusinessUnitSetAddressCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\My\\BusinessUnitSetAddressCustomFieldAction',
        'MyBusinessUnitSetAddressCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\My\\BusinessUnitSetAddressCustomTypeAction',
        'MyBusinessUnitSetContactEmailAction' => 'CommercetoolsSDK\\DTOs\\My\\BusinessUnitSetContactEmailAction',
        'MyBusinessUnitSetCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\My\\BusinessUnitSetCustomFieldAction',
        'MyBusinessUnitSetCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\My\\BusinessUnitSetCustomTypeAction',
        'MyBusinessUnitSetDefaultBillingAddressAction' => 'CommercetoolsSDK\\DTOs\\My\\BusinessUnitSetDefaultBillingAddressAction',
        'MyBusinessUnitSetDefaultShippingAddressAction' => 'CommercetoolsSDK\\DTOs\\My\\BusinessUnitSetDefaultShippingAddressAction',
        'addAddress' => 'CommercetoolsSDK\\DTOs\\My\\BusinessUnitAddAddressAction',
        'addBillingAddressId' => 'CommercetoolsSDK\\DTOs\\My\\BusinessUnitAddBillingAddressIdAction',
        'addShippingAddressId' => 'CommercetoolsSDK\\DTOs\\My\\BusinessUnitAddShippingAddressIdAction',
        'changeAddress' => 'CommercetoolsSDK\\DTOs\\My\\BusinessUnitChangeAddressAction',
        'changeAssociate' => 'CommercetoolsSDK\\DTOs\\My\\BusinessUnitChangeAssociateAction',
        'changeName' => 'CommercetoolsSDK\\DTOs\\My\\BusinessUnitChangeNameAction',
        'changeParentUnit' => 'CommercetoolsSDK\\DTOs\\My\\BusinessUnitChangeParentUnitAction',
        'removeAddress' => 'CommercetoolsSDK\\DTOs\\My\\BusinessUnitRemoveAddressAction',
        'removeAssociate' => 'CommercetoolsSDK\\DTOs\\My\\BusinessUnitRemoveAssociateAction',
        'removeBillingAddressId' => 'CommercetoolsSDK\\DTOs\\My\\BusinessUnitRemoveBillingAddressIdAction',
        'removeShippingAddressId' => 'CommercetoolsSDK\\DTOs\\My\\BusinessUnitRemoveShippingAddressIdAction',
        'setAddressCustomField' => 'CommercetoolsSDK\\DTOs\\My\\BusinessUnitSetAddressCustomFieldAction',
        'setAddressCustomType' => 'CommercetoolsSDK\\DTOs\\My\\BusinessUnitSetAddressCustomTypeAction',
        'setContactEmail' => 'CommercetoolsSDK\\DTOs\\My\\BusinessUnitSetContactEmailAction',
        'setCustomField' => 'CommercetoolsSDK\\DTOs\\My\\BusinessUnitSetCustomFieldAction',
        'setCustomType' => 'CommercetoolsSDK\\DTOs\\My\\BusinessUnitSetCustomTypeAction',
        'setDefaultBillingAddress' => 'CommercetoolsSDK\\DTOs\\My\\BusinessUnitSetDefaultBillingAddressAction',
        'setDefaultShippingAddress' => 'CommercetoolsSDK\\DTOs\\My\\BusinessUnitSetDefaultShippingAddressAction',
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
