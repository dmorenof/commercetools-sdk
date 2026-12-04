<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\BusinessUnit;

class UpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'BusinessUnitAddAddressAction' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\AddAddressAction',
        'BusinessUnitAddAssociateAction' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\AddAssociateAction',
        'BusinessUnitAddBillingAddressIdAction' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\AddBillingAddressIdAction',
        'BusinessUnitAddCustomerGroupAssignmentAction' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\AddCustomerGroupAssignmentAction',
        'BusinessUnitAddShippingAddressIdAction' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\AddShippingAddressIdAction',
        'BusinessUnitAddStoreAction' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\AddStoreAction',
        'BusinessUnitChangeAddressAction' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\ChangeAddressAction',
        'BusinessUnitChangeApprovalRuleModeAction' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\ChangeApprovalRuleModeAction',
        'BusinessUnitChangeAssociateAction' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\ChangeAssociateAction',
        'BusinessUnitChangeAssociateModeAction' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\ChangeAssociateModeAction',
        'BusinessUnitChangeNameAction' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\ChangeNameAction',
        'BusinessUnitChangeParentUnitAction' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\ChangeParentUnitAction',
        'BusinessUnitChangeStatusAction' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\ChangeStatusAction',
        'BusinessUnitRemoveAddressAction' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\RemoveAddressAction',
        'BusinessUnitRemoveAssociateAction' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\RemoveAssociateAction',
        'BusinessUnitRemoveBillingAddressIdAction' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\RemoveBillingAddressIdAction',
        'BusinessUnitRemoveCustomerGroupAssignmentAction' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\RemoveCustomerGroupAssignmentAction',
        'BusinessUnitRemoveShippingAddressIdAction' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\RemoveShippingAddressIdAction',
        'BusinessUnitRemoveStoreAction' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\RemoveStoreAction',
        'BusinessUnitSetAddressCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\SetAddressCustomFieldAction',
        'BusinessUnitSetAddressCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\SetAddressCustomTypeAction',
        'BusinessUnitSetAssociatesAction' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\SetAssociatesAction',
        'BusinessUnitSetContactEmailAction' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\SetContactEmailAction',
        'BusinessUnitSetCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\SetCustomFieldAction',
        'BusinessUnitSetCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\SetCustomTypeAction',
        'BusinessUnitSetCustomerGroupAssignmentsAction' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\SetCustomerGroupAssignmentsAction',
        'BusinessUnitSetDefaultBillingAddressAction' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\SetDefaultBillingAddressAction',
        'BusinessUnitSetDefaultShippingAddressAction' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\SetDefaultShippingAddressAction',
        'BusinessUnitSetStoreModeAction' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\SetStoreModeAction',
        'BusinessUnitSetStoresAction' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\SetStoresAction',
        'BusinessUnitSetUnitTypeAction' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\SetUnitTypeAction',
        'addAddress' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\AddAddressAction',
        'addAssociate' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\AddAssociateAction',
        'addBillingAddressId' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\AddBillingAddressIdAction',
        'addCustomerGroupAssignment' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\AddCustomerGroupAssignmentAction',
        'addShippingAddressId' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\AddShippingAddressIdAction',
        'addStore' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\AddStoreAction',
        'changeAddress' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\ChangeAddressAction',
        'changeApprovalRuleMode' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\ChangeApprovalRuleModeAction',
        'changeAssociate' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\ChangeAssociateAction',
        'changeAssociateMode' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\ChangeAssociateModeAction',
        'changeName' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\ChangeNameAction',
        'changeParentUnit' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\ChangeParentUnitAction',
        'changeStatus' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\ChangeStatusAction',
        'removeAddress' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\RemoveAddressAction',
        'removeAssociate' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\RemoveAssociateAction',
        'removeBillingAddressId' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\RemoveBillingAddressIdAction',
        'removeCustomerGroupAssignment' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\RemoveCustomerGroupAssignmentAction',
        'removeShippingAddressId' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\RemoveShippingAddressIdAction',
        'removeStore' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\RemoveStoreAction',
        'setAddressCustomField' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\SetAddressCustomFieldAction',
        'setAddressCustomType' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\SetAddressCustomTypeAction',
        'setAssociates' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\SetAssociatesAction',
        'setContactEmail' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\SetContactEmailAction',
        'setCustomField' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\SetCustomFieldAction',
        'setCustomType' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\SetCustomTypeAction',
        'setCustomerGroupAssignments' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\SetCustomerGroupAssignmentsAction',
        'setDefaultBillingAddress' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\SetDefaultBillingAddressAction',
        'setDefaultShippingAddress' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\SetDefaultShippingAddressAction',
        'setStoreMode' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\SetStoreModeAction',
        'setStores' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\SetStoresAction',
        'setUnitType' => 'CommercetoolsSDK\\DTOs\\BusinessUnit\\SetUnitTypeAction',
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
