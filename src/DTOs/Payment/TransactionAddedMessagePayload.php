<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class TransactionAddedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'transaction',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Transaction $transaction;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'transaction' => $value instanceof \stdClass ? $this->transaction = new \CommercetoolsSDK\DTOs\Transaction($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
