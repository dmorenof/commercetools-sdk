<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Attribute;

class GroupUpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'AttributeGroupAddAttributeAction' => 'CommercetoolsSDK\\DTOs\\Attribute\\GroupAddAttributeAction',
        'AttributeGroupChangeNameAction' => 'CommercetoolsSDK\\DTOs\\Attribute\\GroupChangeNameAction',
        'AttributeGroupRemoveAttributeAction' => 'CommercetoolsSDK\\DTOs\\Attribute\\GroupRemoveAttributeAction',
        'AttributeGroupSetAttributesAction' => 'CommercetoolsSDK\\DTOs\\Attribute\\GroupSetAttributesAction',
        'AttributeGroupSetDescriptionAction' => 'CommercetoolsSDK\\DTOs\\Attribute\\GroupSetDescriptionAction',
        'AttributeGroupSetKeyAction' => 'CommercetoolsSDK\\DTOs\\Attribute\\GroupSetKeyAction',
        'addAttribute' => 'CommercetoolsSDK\\DTOs\\Attribute\\GroupAddAttributeAction',
        'changeName' => 'CommercetoolsSDK\\DTOs\\Attribute\\GroupChangeNameAction',
        'removeAttribute' => 'CommercetoolsSDK\\DTOs\\Attribute\\GroupRemoveAttributeAction',
        'setAttributes' => 'CommercetoolsSDK\\DTOs\\Attribute\\GroupSetAttributesAction',
        'setDescription' => 'CommercetoolsSDK\\DTOs\\Attribute\\GroupSetDescriptionAction',
        'setKey' => 'CommercetoolsSDK\\DTOs\\Attribute\\GroupSetKeyAction',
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
