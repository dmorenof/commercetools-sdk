<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\InventoryEntry;

class UpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'InventoryEntryAddQuantityAction' => 'CommercetoolsSDK\\DTOs\\InventoryEntry\\AddQuantityAction',
        'InventoryEntryChangeQuantityAction' => 'CommercetoolsSDK\\DTOs\\InventoryEntry\\ChangeQuantityAction',
        'InventoryEntryRemoveQuantityAction' => 'CommercetoolsSDK\\DTOs\\InventoryEntry\\RemoveQuantityAction',
        'InventoryEntrySetCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\InventoryEntry\\SetCustomFieldAction',
        'InventoryEntrySetCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\InventoryEntry\\SetCustomTypeAction',
        'InventoryEntrySetExpectedDeliveryAction' => 'CommercetoolsSDK\\DTOs\\InventoryEntry\\SetExpectedDeliveryAction',
        'InventoryEntrySetInventoryLimitsAction' => 'CommercetoolsSDK\\DTOs\\InventoryEntry\\SetInventoryLimitsAction',
        'InventoryEntrySetKeyAction' => 'CommercetoolsSDK\\DTOs\\InventoryEntry\\SetKeyAction',
        'InventoryEntrySetReorderPointAction' => 'CommercetoolsSDK\\DTOs\\InventoryEntry\\SetReorderPointAction',
        'InventoryEntrySetReservationExpirationInMinutesAction' => 'CommercetoolsSDK\\DTOs\\InventoryEntry\\SetReservationExpirationInMinutesAction',
        'InventoryEntrySetRestockableInDaysAction' => 'CommercetoolsSDK\\DTOs\\InventoryEntry\\SetRestockableInDaysAction',
        'InventoryEntrySetSafetyStockAction' => 'CommercetoolsSDK\\DTOs\\InventoryEntry\\SetSafetyStockAction',
        'InventoryEntrySetSupplyChannelAction' => 'CommercetoolsSDK\\DTOs\\InventoryEntry\\SetSupplyChannelAction',
        'addQuantity' => 'CommercetoolsSDK\\DTOs\\InventoryEntry\\AddQuantityAction',
        'changeQuantity' => 'CommercetoolsSDK\\DTOs\\InventoryEntry\\ChangeQuantityAction',
        'removeQuantity' => 'CommercetoolsSDK\\DTOs\\InventoryEntry\\RemoveQuantityAction',
        'setCustomField' => 'CommercetoolsSDK\\DTOs\\InventoryEntry\\SetCustomFieldAction',
        'setCustomType' => 'CommercetoolsSDK\\DTOs\\InventoryEntry\\SetCustomTypeAction',
        'setExpectedDelivery' => 'CommercetoolsSDK\\DTOs\\InventoryEntry\\SetExpectedDeliveryAction',
        'setInventoryLimits' => 'CommercetoolsSDK\\DTOs\\InventoryEntry\\SetInventoryLimitsAction',
        'setKey' => 'CommercetoolsSDK\\DTOs\\InventoryEntry\\SetKeyAction',
        'setReorderPoint' => 'CommercetoolsSDK\\DTOs\\InventoryEntry\\SetReorderPointAction',
        'setReservationExpirationInMinutes' => 'CommercetoolsSDK\\DTOs\\InventoryEntry\\SetReservationExpirationInMinutesAction',
        'setRestockableInDays' => 'CommercetoolsSDK\\DTOs\\InventoryEntry\\SetRestockableInDaysAction',
        'setSafetyStock' => 'CommercetoolsSDK\\DTOs\\InventoryEntry\\SetSafetyStockAction',
        'setSupplyChannel' => 'CommercetoolsSDK\\DTOs\\InventoryEntry\\SetSupplyChannelAction',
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
