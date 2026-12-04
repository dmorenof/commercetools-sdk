<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Discount;

class CodeUpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'DiscountCodeChangeCartDiscountsAction' => 'CommercetoolsSDK\\DTOs\\Discount\\CodeChangeCartDiscountsAction',
        'DiscountCodeChangeGroupsAction' => 'CommercetoolsSDK\\DTOs\\Discount\\CodeChangeGroupsAction',
        'DiscountCodeChangeIsActiveAction' => 'CommercetoolsSDK\\DTOs\\Discount\\CodeChangeIsActiveAction',
        'DiscountCodeSetCartPredicateAction' => 'CommercetoolsSDK\\DTOs\\Discount\\CodeSetCartPredicateAction',
        'DiscountCodeSetCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\Discount\\CodeSetCustomFieldAction',
        'DiscountCodeSetCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\Discount\\CodeSetCustomTypeAction',
        'DiscountCodeSetDescriptionAction' => 'CommercetoolsSDK\\DTOs\\Discount\\CodeSetDescriptionAction',
        'DiscountCodeSetKeyAction' => 'CommercetoolsSDK\\DTOs\\Discount\\CodeSetKeyAction',
        'DiscountCodeSetMaxApplicationsAction' => 'CommercetoolsSDK\\DTOs\\Discount\\CodeSetMaxApplicationsAction',
        'DiscountCodeSetMaxApplicationsPerCustomerAction' => 'CommercetoolsSDK\\DTOs\\Discount\\CodeSetMaxApplicationsPerCustomerAction',
        'DiscountCodeSetNameAction' => 'CommercetoolsSDK\\DTOs\\Discount\\CodeSetNameAction',
        'DiscountCodeSetValidFromAction' => 'CommercetoolsSDK\\DTOs\\Discount\\CodeSetValidFromAction',
        'DiscountCodeSetValidFromAndUntilAction' => 'CommercetoolsSDK\\DTOs\\Discount\\CodeSetValidFromAndUntilAction',
        'DiscountCodeSetValidUntilAction' => 'CommercetoolsSDK\\DTOs\\Discount\\CodeSetValidUntilAction',
        'changeCartDiscounts' => 'CommercetoolsSDK\\DTOs\\Discount\\CodeChangeCartDiscountsAction',
        'changeGroups' => 'CommercetoolsSDK\\DTOs\\Discount\\CodeChangeGroupsAction',
        'changeIsActive' => 'CommercetoolsSDK\\DTOs\\Discount\\CodeChangeIsActiveAction',
        'setCartPredicate' => 'CommercetoolsSDK\\DTOs\\Discount\\CodeSetCartPredicateAction',
        'setCustomField' => 'CommercetoolsSDK\\DTOs\\Discount\\CodeSetCustomFieldAction',
        'setCustomType' => 'CommercetoolsSDK\\DTOs\\Discount\\CodeSetCustomTypeAction',
        'setDescription' => 'CommercetoolsSDK\\DTOs\\Discount\\CodeSetDescriptionAction',
        'setKey' => 'CommercetoolsSDK\\DTOs\\Discount\\CodeSetKeyAction',
        'setMaxApplications' => 'CommercetoolsSDK\\DTOs\\Discount\\CodeSetMaxApplicationsAction',
        'setMaxApplicationsPerCustomer' => 'CommercetoolsSDK\\DTOs\\Discount\\CodeSetMaxApplicationsPerCustomerAction',
        'setName' => 'CommercetoolsSDK\\DTOs\\Discount\\CodeSetNameAction',
        'setValidFrom' => 'CommercetoolsSDK\\DTOs\\Discount\\CodeSetValidFromAction',
        'setValidFromAndUntil' => 'CommercetoolsSDK\\DTOs\\Discount\\CodeSetValidFromAndUntilAction',
        'setValidUntil' => 'CommercetoolsSDK\\DTOs\\Discount\\CodeSetValidUntilAction',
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
