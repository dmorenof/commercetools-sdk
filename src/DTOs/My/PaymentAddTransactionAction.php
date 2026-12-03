<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

final class PaymentAddTransactionAction extends \CommercetoolsSDK\DTOs\My\PaymentUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'transaction',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Transaction\Draft $transaction;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'transaction' => $value instanceof \stdClass ? $this->transaction = new \CommercetoolsSDK\DTOs\Transaction\Draft($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
