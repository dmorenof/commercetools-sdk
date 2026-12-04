<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

class MethodUpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'PaymentMethodSetCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\Payment\\MethodSetCustomFieldAction',
        'PaymentMethodSetCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\Payment\\MethodSetCustomTypeAction',
        'PaymentMethodSetDefaultAction' => 'CommercetoolsSDK\\DTOs\\Payment\\MethodSetDefaultAction',
        'PaymentMethodSetInterfaceAccountAction' => 'CommercetoolsSDK\\DTOs\\Payment\\MethodSetInterfaceAccountAction',
        'PaymentMethodSetKeyAction' => 'CommercetoolsSDK\\DTOs\\Payment\\MethodSetKeyAction',
        'PaymentMethodSetMethodAction' => 'CommercetoolsSDK\\DTOs\\Payment\\MethodSetMethodAction',
        'PaymentMethodSetNameAction' => 'CommercetoolsSDK\\DTOs\\Payment\\MethodSetNameAction',
        'PaymentMethodSetPaymentInterfaceAction' => 'CommercetoolsSDK\\DTOs\\Payment\\MethodSetPaymentInterfaceAction',
        'PaymentMethodSetPaymentMethodStatusAction' => 'CommercetoolsSDK\\DTOs\\Payment\\MethodSetPaymentMethodStatusAction',
        'setCustomField' => 'CommercetoolsSDK\\DTOs\\Payment\\MethodSetCustomFieldAction',
        'setCustomType' => 'CommercetoolsSDK\\DTOs\\Payment\\MethodSetCustomTypeAction',
        'setDefault' => 'CommercetoolsSDK\\DTOs\\Payment\\MethodSetDefaultAction',
        'setInterfaceAccount' => 'CommercetoolsSDK\\DTOs\\Payment\\MethodSetInterfaceAccountAction',
        'setKey' => 'CommercetoolsSDK\\DTOs\\Payment\\MethodSetKeyAction',
        'setMethod' => 'CommercetoolsSDK\\DTOs\\Payment\\MethodSetMethodAction',
        'setName' => 'CommercetoolsSDK\\DTOs\\Payment\\MethodSetNameAction',
        'setPaymentInterface' => 'CommercetoolsSDK\\DTOs\\Payment\\MethodSetPaymentInterfaceAction',
        'setPaymentMethodStatus' => 'CommercetoolsSDK\\DTOs\\Payment\\MethodSetPaymentMethodStatusAction',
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
