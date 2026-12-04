<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

class GroupUpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'CustomerGroupChangeNameAction' => 'CommercetoolsSDK\\DTOs\\Customer\\GroupChangeNameAction',
        'CustomerGroupSetCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\Customer\\GroupSetCustomFieldAction',
        'CustomerGroupSetCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\Customer\\GroupSetCustomTypeAction',
        'CustomerGroupSetKeyAction' => 'CommercetoolsSDK\\DTOs\\Customer\\GroupSetKeyAction',
        'changeName' => 'CommercetoolsSDK\\DTOs\\Customer\\GroupChangeNameAction',
        'setCustomField' => 'CommercetoolsSDK\\DTOs\\Customer\\GroupSetCustomFieldAction',
        'setCustomType' => 'CommercetoolsSDK\\DTOs\\Customer\\GroupSetCustomTypeAction',
        'setKey' => 'CommercetoolsSDK\\DTOs\\Customer\\GroupSetKeyAction',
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
