<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Discount;

class GroupUpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'DiscountGroupSetDescriptionAction' => 'CommercetoolsSDK\\DTOs\\Discount\\GroupSetDescriptionAction',
        'DiscountGroupSetIsActiveAction' => 'CommercetoolsSDK\\DTOs\\Discount\\GroupSetIsActiveAction',
        'DiscountGroupSetKeyAction' => 'CommercetoolsSDK\\DTOs\\Discount\\GroupSetKeyAction',
        'DiscountGroupSetNameAction' => 'CommercetoolsSDK\\DTOs\\Discount\\GroupSetNameAction',
        'DiscountGroupSetSortOrderAction' => 'CommercetoolsSDK\\DTOs\\Discount\\GroupSetSortOrderAction',
        'setDescription' => 'CommercetoolsSDK\\DTOs\\Discount\\GroupSetDescriptionAction',
        'setIsActive' => 'CommercetoolsSDK\\DTOs\\Discount\\GroupSetIsActiveAction',
        'setKey' => 'CommercetoolsSDK\\DTOs\\Discount\\GroupSetKeyAction',
        'setName' => 'CommercetoolsSDK\\DTOs\\Discount\\GroupSetNameAction',
        'setSortOrder' => 'CommercetoolsSDK\\DTOs\\Discount\\GroupSetSortOrderAction',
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
