<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\AssociateRole;

class UpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'AssociateRoleAddPermissionAction' => 'CommercetoolsSDK\\DTOs\\AssociateRole\\AddPermissionAction',
        'AssociateRoleChangeBuyerAssignableAction' => 'CommercetoolsSDK\\DTOs\\AssociateRole\\ChangeBuyerAssignableAction',
        'AssociateRoleRemovePermissionAction' => 'CommercetoolsSDK\\DTOs\\AssociateRole\\RemovePermissionAction',
        'AssociateRoleSetCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\AssociateRole\\SetCustomFieldAction',
        'AssociateRoleSetCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\AssociateRole\\SetCustomTypeAction',
        'AssociateRoleSetNameAction' => 'CommercetoolsSDK\\DTOs\\AssociateRole\\SetNameAction',
        'AssociateRoleSetPermissionsAction' => 'CommercetoolsSDK\\DTOs\\AssociateRole\\SetPermissionsAction',
        'addPermission' => 'CommercetoolsSDK\\DTOs\\AssociateRole\\AddPermissionAction',
        'changeBuyerAssignable' => 'CommercetoolsSDK\\DTOs\\AssociateRole\\ChangeBuyerAssignableAction',
        'removePermission' => 'CommercetoolsSDK\\DTOs\\AssociateRole\\RemovePermissionAction',
        'setCustomField' => 'CommercetoolsSDK\\DTOs\\AssociateRole\\SetCustomFieldAction',
        'setCustomType' => 'CommercetoolsSDK\\DTOs\\AssociateRole\\SetCustomTypeAction',
        'setName' => 'CommercetoolsSDK\\DTOs\\AssociateRole\\SetNameAction',
        'setPermissions' => 'CommercetoolsSDK\\DTOs\\AssociateRole\\SetPermissionsAction',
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
