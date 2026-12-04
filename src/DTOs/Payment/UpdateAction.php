<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

class UpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'PaymentAddInterfaceInteractionAction' => 'CommercetoolsSDK\\DTOs\\Payment\\AddInterfaceInteractionAction',
        'PaymentAddTransactionAction' => 'CommercetoolsSDK\\DTOs\\Payment\\AddTransactionAction',
        'PaymentChangeAmountPlannedAction' => 'CommercetoolsSDK\\DTOs\\Payment\\ChangeAmountPlannedAction',
        'PaymentChangeTransactionInteractionIdAction' => 'CommercetoolsSDK\\DTOs\\Payment\\ChangeTransactionInteractionIdAction',
        'PaymentChangeTransactionStateAction' => 'CommercetoolsSDK\\DTOs\\Payment\\ChangeTransactionStateAction',
        'PaymentChangeTransactionTimestampAction' => 'CommercetoolsSDK\\DTOs\\Payment\\ChangeTransactionTimestampAction',
        'PaymentSetAmountPaidAction' => 'CommercetoolsSDK\\DTOs\\Payment\\SetAmountPaidAction',
        'PaymentSetAmountRefundedAction' => 'CommercetoolsSDK\\DTOs\\Payment\\SetAmountRefundedAction',
        'PaymentSetAnonymousIdAction' => 'CommercetoolsSDK\\DTOs\\Payment\\SetAnonymousIdAction',
        'PaymentSetAuthorizationAction' => 'CommercetoolsSDK\\DTOs\\Payment\\SetAuthorizationAction',
        'PaymentSetCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\Payment\\SetCustomFieldAction',
        'PaymentSetCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\Payment\\SetCustomTypeAction',
        'PaymentSetCustomerAction' => 'CommercetoolsSDK\\DTOs\\Payment\\SetCustomerAction',
        'PaymentSetExternalIdAction' => 'CommercetoolsSDK\\DTOs\\Payment\\SetExternalIdAction',
        'PaymentSetInterfaceIdAction' => 'CommercetoolsSDK\\DTOs\\Payment\\SetInterfaceIdAction',
        'PaymentSetKeyAction' => 'CommercetoolsSDK\\DTOs\\Payment\\SetKeyAction',
        'PaymentSetMethodInfoAction' => 'CommercetoolsSDK\\DTOs\\Payment\\SetMethodInfoAction',
        'PaymentSetMethodInfoCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\Payment\\SetMethodInfoCustomFieldAction',
        'PaymentSetMethodInfoCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\Payment\\SetMethodInfoCustomTypeAction',
        'PaymentSetMethodInfoInterfaceAccountAction' => 'CommercetoolsSDK\\DTOs\\Payment\\SetMethodInfoInterfaceAccountAction',
        'PaymentSetMethodInfoInterfaceAction' => 'CommercetoolsSDK\\DTOs\\Payment\\SetMethodInfoInterfaceAction',
        'PaymentSetMethodInfoMethodAction' => 'CommercetoolsSDK\\DTOs\\Payment\\SetMethodInfoMethodAction',
        'PaymentSetMethodInfoNameAction' => 'CommercetoolsSDK\\DTOs\\Payment\\SetMethodInfoNameAction',
        'PaymentSetMethodInfoTokenAction' => 'CommercetoolsSDK\\DTOs\\Payment\\SetMethodInfoTokenAction',
        'PaymentSetStatusInterfaceCodeAction' => 'CommercetoolsSDK\\DTOs\\Payment\\SetStatusInterfaceCodeAction',
        'PaymentSetStatusInterfaceTextAction' => 'CommercetoolsSDK\\DTOs\\Payment\\SetStatusInterfaceTextAction',
        'PaymentSetTransactionCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\Payment\\SetTransactionCustomFieldAction',
        'PaymentSetTransactionCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\Payment\\SetTransactionCustomTypeAction',
        'PaymentSetTransactionInterfaceIdAction' => 'CommercetoolsSDK\\DTOs\\Payment\\SetTransactionInterfaceIdAction',
        'PaymentTransitionStateAction' => 'CommercetoolsSDK\\DTOs\\Payment\\TransitionStateAction',
        'addInterfaceInteraction' => 'CommercetoolsSDK\\DTOs\\Payment\\AddInterfaceInteractionAction',
        'addTransaction' => 'CommercetoolsSDK\\DTOs\\Payment\\AddTransactionAction',
        'changeAmountPlanned' => 'CommercetoolsSDK\\DTOs\\Payment\\ChangeAmountPlannedAction',
        'changeTransactionInteractionId' => 'CommercetoolsSDK\\DTOs\\Payment\\ChangeTransactionInteractionIdAction',
        'changeTransactionState' => 'CommercetoolsSDK\\DTOs\\Payment\\ChangeTransactionStateAction',
        'changeTransactionTimestamp' => 'CommercetoolsSDK\\DTOs\\Payment\\ChangeTransactionTimestampAction',
        'setAmountPaid' => 'CommercetoolsSDK\\DTOs\\Payment\\SetAmountPaidAction',
        'setAmountRefunded' => 'CommercetoolsSDK\\DTOs\\Payment\\SetAmountRefundedAction',
        'setAnonymousId' => 'CommercetoolsSDK\\DTOs\\Payment\\SetAnonymousIdAction',
        'setAuthorization' => 'CommercetoolsSDK\\DTOs\\Payment\\SetAuthorizationAction',
        'setCustomField' => 'CommercetoolsSDK\\DTOs\\Payment\\SetCustomFieldAction',
        'setCustomType' => 'CommercetoolsSDK\\DTOs\\Payment\\SetCustomTypeAction',
        'setCustomer' => 'CommercetoolsSDK\\DTOs\\Payment\\SetCustomerAction',
        'setExternalId' => 'CommercetoolsSDK\\DTOs\\Payment\\SetExternalIdAction',
        'setInterfaceId' => 'CommercetoolsSDK\\DTOs\\Payment\\SetInterfaceIdAction',
        'setKey' => 'CommercetoolsSDK\\DTOs\\Payment\\SetKeyAction',
        'setMethodInfo' => 'CommercetoolsSDK\\DTOs\\Payment\\SetMethodInfoAction',
        'setMethodInfoCustomField' => 'CommercetoolsSDK\\DTOs\\Payment\\SetMethodInfoCustomFieldAction',
        'setMethodInfoCustomType' => 'CommercetoolsSDK\\DTOs\\Payment\\SetMethodInfoCustomTypeAction',
        'setMethodInfoInterface' => 'CommercetoolsSDK\\DTOs\\Payment\\SetMethodInfoInterfaceAction',
        'setMethodInfoInterfaceAccount' => 'CommercetoolsSDK\\DTOs\\Payment\\SetMethodInfoInterfaceAccountAction',
        'setMethodInfoMethod' => 'CommercetoolsSDK\\DTOs\\Payment\\SetMethodInfoMethodAction',
        'setMethodInfoName' => 'CommercetoolsSDK\\DTOs\\Payment\\SetMethodInfoNameAction',
        'setMethodInfoToken' => 'CommercetoolsSDK\\DTOs\\Payment\\SetMethodInfoTokenAction',
        'setStatusInterfaceCode' => 'CommercetoolsSDK\\DTOs\\Payment\\SetStatusInterfaceCodeAction',
        'setStatusInterfaceText' => 'CommercetoolsSDK\\DTOs\\Payment\\SetStatusInterfaceTextAction',
        'setTransactionCustomField' => 'CommercetoolsSDK\\DTOs\\Payment\\SetTransactionCustomFieldAction',
        'setTransactionCustomType' => 'CommercetoolsSDK\\DTOs\\Payment\\SetTransactionCustomTypeAction',
        'setTransactionInterfaceId' => 'CommercetoolsSDK\\DTOs\\Payment\\SetTransactionInterfaceIdAction',
        'transitionState' => 'CommercetoolsSDK\\DTOs\\Payment\\TransitionStateAction',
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
