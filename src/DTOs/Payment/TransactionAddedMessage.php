<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class TransactionAddedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'transaction',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Transaction $transaction;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'transaction' => $value instanceof \stdClass ? $this->transaction = new \CommercetoolsSDK\DTOs\Transaction($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
