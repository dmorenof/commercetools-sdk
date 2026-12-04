<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Channel;

class UpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'ChannelAddRolesAction' => 'CommercetoolsSDK\\DTOs\\Channel\\AddRolesAction',
        'ChannelChangeDescriptionAction' => 'CommercetoolsSDK\\DTOs\\Channel\\ChangeDescriptionAction',
        'ChannelChangeKeyAction' => 'CommercetoolsSDK\\DTOs\\Channel\\ChangeKeyAction',
        'ChannelChangeNameAction' => 'CommercetoolsSDK\\DTOs\\Channel\\ChangeNameAction',
        'ChannelRemoveRolesAction' => 'CommercetoolsSDK\\DTOs\\Channel\\RemoveRolesAction',
        'ChannelSetAddressAction' => 'CommercetoolsSDK\\DTOs\\Channel\\SetAddressAction',
        'ChannelSetAddressCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\Channel\\SetAddressCustomFieldAction',
        'ChannelSetAddressCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\Channel\\SetAddressCustomTypeAction',
        'ChannelSetCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\Channel\\SetCustomFieldAction',
        'ChannelSetCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\Channel\\SetCustomTypeAction',
        'ChannelSetGeoLocationAction' => 'CommercetoolsSDK\\DTOs\\Channel\\SetGeoLocationAction',
        'ChannelSetRolesAction' => 'CommercetoolsSDK\\DTOs\\Channel\\SetRolesAction',
        'addRoles' => 'CommercetoolsSDK\\DTOs\\Channel\\AddRolesAction',
        'changeDescription' => 'CommercetoolsSDK\\DTOs\\Channel\\ChangeDescriptionAction',
        'changeKey' => 'CommercetoolsSDK\\DTOs\\Channel\\ChangeKeyAction',
        'changeName' => 'CommercetoolsSDK\\DTOs\\Channel\\ChangeNameAction',
        'removeRoles' => 'CommercetoolsSDK\\DTOs\\Channel\\RemoveRolesAction',
        'setAddress' => 'CommercetoolsSDK\\DTOs\\Channel\\SetAddressAction',
        'setAddressCustomField' => 'CommercetoolsSDK\\DTOs\\Channel\\SetAddressCustomFieldAction',
        'setAddressCustomType' => 'CommercetoolsSDK\\DTOs\\Channel\\SetAddressCustomTypeAction',
        'setCustomField' => 'CommercetoolsSDK\\DTOs\\Channel\\SetCustomFieldAction',
        'setCustomType' => 'CommercetoolsSDK\\DTOs\\Channel\\SetCustomTypeAction',
        'setGeoLocation' => 'CommercetoolsSDK\\DTOs\\Channel\\SetGeoLocationAction',
        'setRoles' => 'CommercetoolsSDK\\DTOs\\Channel\\SetRolesAction',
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
