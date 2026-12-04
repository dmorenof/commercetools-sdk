<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\State;

class UpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'StateAddRolesAction' => 'CommercetoolsSDK\\DTOs\\State\\AddRolesAction',
        'StateChangeInitialAction' => 'CommercetoolsSDK\\DTOs\\State\\ChangeInitialAction',
        'StateChangeKeyAction' => 'CommercetoolsSDK\\DTOs\\State\\ChangeKeyAction',
        'StateChangeTypeAction' => 'CommercetoolsSDK\\DTOs\\State\\ChangeTypeAction',
        'StateRemoveRolesAction' => 'CommercetoolsSDK\\DTOs\\State\\RemoveRolesAction',
        'StateSetDescriptionAction' => 'CommercetoolsSDK\\DTOs\\State\\SetDescriptionAction',
        'StateSetNameAction' => 'CommercetoolsSDK\\DTOs\\State\\SetNameAction',
        'StateSetRolesAction' => 'CommercetoolsSDK\\DTOs\\State\\SetRolesAction',
        'StateSetTransitionsAction' => 'CommercetoolsSDK\\DTOs\\State\\SetTransitionsAction',
        'addRoles' => 'CommercetoolsSDK\\DTOs\\State\\AddRolesAction',
        'changeInitial' => 'CommercetoolsSDK\\DTOs\\State\\ChangeInitialAction',
        'changeKey' => 'CommercetoolsSDK\\DTOs\\State\\ChangeKeyAction',
        'changeType' => 'CommercetoolsSDK\\DTOs\\State\\ChangeTypeAction',
        'removeRoles' => 'CommercetoolsSDK\\DTOs\\State\\RemoveRolesAction',
        'setDescription' => 'CommercetoolsSDK\\DTOs\\State\\SetDescriptionAction',
        'setName' => 'CommercetoolsSDK\\DTOs\\State\\SetNameAction',
        'setRoles' => 'CommercetoolsSDK\\DTOs\\State\\SetRolesAction',
        'setTransitions' => 'CommercetoolsSDK\\DTOs\\State\\SetTransitionsAction',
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
