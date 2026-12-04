<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

final class PaymentDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'amountPlanned',
    ];

    public \CommercetoolsSDK\DTOs\Money $amountPlanned;
    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    public \CommercetoolsSDK\DTOs\Payment\MethodInfoDraft $paymentMethodInfo;
    public \CommercetoolsSDK\DTOs\My\TransactionDraft $transaction;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amountPlanned' => $value instanceof \stdClass ? $this->amountPlanned = new \CommercetoolsSDK\DTOs\Money($value) : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'paymentMethodInfo' => $value instanceof \stdClass ? $this->paymentMethodInfo = new \CommercetoolsSDK\DTOs\Payment\MethodInfoDraft($value) : parent::assignMember($name, $value),
            'transaction' => $value instanceof \stdClass ? $this->transaction = new \CommercetoolsSDK\DTOs\My\TransactionDraft($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
