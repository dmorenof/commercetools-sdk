<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

class DiscountUpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'ProductDiscountChangeIsActiveAction' => 'CommercetoolsSDK\\DTOs\\Product\\DiscountChangeIsActiveAction',
        'ProductDiscountChangeNameAction' => 'CommercetoolsSDK\\DTOs\\Product\\DiscountChangeNameAction',
        'ProductDiscountChangePredicateAction' => 'CommercetoolsSDK\\DTOs\\Product\\DiscountChangePredicateAction',
        'ProductDiscountChangeSortOrderAction' => 'CommercetoolsSDK\\DTOs\\Product\\DiscountChangeSortOrderAction',
        'ProductDiscountChangeValueAction' => 'CommercetoolsSDK\\DTOs\\Product\\DiscountChangeValueAction',
        'ProductDiscountSetDescriptionAction' => 'CommercetoolsSDK\\DTOs\\Product\\DiscountSetDescriptionAction',
        'ProductDiscountSetKeyAction' => 'CommercetoolsSDK\\DTOs\\Product\\DiscountSetKeyAction',
        'ProductDiscountSetValidFromAction' => 'CommercetoolsSDK\\DTOs\\Product\\DiscountSetValidFromAction',
        'ProductDiscountSetValidFromAndUntilAction' => 'CommercetoolsSDK\\DTOs\\Product\\DiscountSetValidFromAndUntilAction',
        'ProductDiscountSetValidUntilAction' => 'CommercetoolsSDK\\DTOs\\Product\\DiscountSetValidUntilAction',
        'changeIsActive' => 'CommercetoolsSDK\\DTOs\\Product\\DiscountChangeIsActiveAction',
        'changeName' => 'CommercetoolsSDK\\DTOs\\Product\\DiscountChangeNameAction',
        'changePredicate' => 'CommercetoolsSDK\\DTOs\\Product\\DiscountChangePredicateAction',
        'changeSortOrder' => 'CommercetoolsSDK\\DTOs\\Product\\DiscountChangeSortOrderAction',
        'changeValue' => 'CommercetoolsSDK\\DTOs\\Product\\DiscountChangeValueAction',
        'setDescription' => 'CommercetoolsSDK\\DTOs\\Product\\DiscountSetDescriptionAction',
        'setKey' => 'CommercetoolsSDK\\DTOs\\Product\\DiscountSetKeyAction',
        'setValidFrom' => 'CommercetoolsSDK\\DTOs\\Product\\DiscountSetValidFromAction',
        'setValidFromAndUntil' => 'CommercetoolsSDK\\DTOs\\Product\\DiscountSetValidFromAndUntilAction',
        'setValidUntil' => 'CommercetoolsSDK\\DTOs\\Product\\DiscountSetValidUntilAction',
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
