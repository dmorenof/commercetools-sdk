<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

class PaymentUpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'MyPaymentAddTransactionAction' => 'CommercetoolsSDK\\DTOs\\My\\PaymentAddTransactionAction',
        'MyPaymentChangeAmountPlannedAction' => 'CommercetoolsSDK\\DTOs\\My\\PaymentChangeAmountPlannedAction',
        'MyPaymentSetCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\My\\PaymentSetCustomFieldAction',
        'MyPaymentSetMethodInfoCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\My\\PaymentSetMethodInfoCustomFieldAction',
        'MyPaymentSetMethodInfoCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\My\\PaymentSetMethodInfoCustomTypeAction',
        'MyPaymentSetMethodInfoInterfaceAccountAction' => 'CommercetoolsSDK\\DTOs\\My\\PaymentSetMethodInfoInterfaceAccountAction',
        'MyPaymentSetMethodInfoInterfaceAction' => 'CommercetoolsSDK\\DTOs\\My\\PaymentSetMethodInfoInterfaceAction',
        'MyPaymentSetMethodInfoMethodAction' => 'CommercetoolsSDK\\DTOs\\My\\PaymentSetMethodInfoMethodAction',
        'MyPaymentSetMethodInfoNameAction' => 'CommercetoolsSDK\\DTOs\\My\\PaymentSetMethodInfoNameAction',
        'MyPaymentSetTransactionCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\My\\PaymentSetTransactionCustomFieldAction',
        'addTransaction' => 'CommercetoolsSDK\\DTOs\\My\\PaymentAddTransactionAction',
        'changeAmountPlanned' => 'CommercetoolsSDK\\DTOs\\My\\PaymentChangeAmountPlannedAction',
        'setCustomField' => 'CommercetoolsSDK\\DTOs\\My\\PaymentSetCustomFieldAction',
        'setMethodInfoCustomField' => 'CommercetoolsSDK\\DTOs\\My\\PaymentSetMethodInfoCustomFieldAction',
        'setMethodInfoCustomType' => 'CommercetoolsSDK\\DTOs\\My\\PaymentSetMethodInfoCustomTypeAction',
        'setMethodInfoInterface' => 'CommercetoolsSDK\\DTOs\\My\\PaymentSetMethodInfoInterfaceAction',
        'setMethodInfoInterfaceAccount' => 'CommercetoolsSDK\\DTOs\\My\\PaymentSetMethodInfoInterfaceAccountAction',
        'setMethodInfoMethod' => 'CommercetoolsSDK\\DTOs\\My\\PaymentSetMethodInfoMethodAction',
        'setMethodInfoName' => 'CommercetoolsSDK\\DTOs\\My\\PaymentSetMethodInfoNameAction',
        'setTransactionCustomField' => 'CommercetoolsSDK\\DTOs\\My\\PaymentSetTransactionCustomFieldAction',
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
