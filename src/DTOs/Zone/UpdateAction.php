<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Zone;

class UpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'ZoneAddLocationAction' => 'CommercetoolsSDK\\DTOs\\Zone\\AddLocationAction',
        'ZoneChangeNameAction' => 'CommercetoolsSDK\\DTOs\\Zone\\ChangeNameAction',
        'ZoneRemoveLocationAction' => 'CommercetoolsSDK\\DTOs\\Zone\\RemoveLocationAction',
        'ZoneSetDescriptionAction' => 'CommercetoolsSDK\\DTOs\\Zone\\SetDescriptionAction',
        'ZoneSetKeyAction' => 'CommercetoolsSDK\\DTOs\\Zone\\SetKeyAction',
        'addLocation' => 'CommercetoolsSDK\\DTOs\\Zone\\AddLocationAction',
        'changeName' => 'CommercetoolsSDK\\DTOs\\Zone\\ChangeNameAction',
        'removeLocation' => 'CommercetoolsSDK\\DTOs\\Zone\\RemoveLocationAction',
        'setDescription' => 'CommercetoolsSDK\\DTOs\\Zone\\SetDescriptionAction',
        'setKey' => 'CommercetoolsSDK\\DTOs\\Zone\\SetKeyAction',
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
