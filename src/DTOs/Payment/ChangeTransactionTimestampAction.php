<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class ChangeTransactionTimestampAction extends \CommercetoolsSDK\DTOs\Payment\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'timestamp',
        'transactionId',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Timestamp of the Transaction as reported by the payment service.
     * Format: date-time
     */
    public string $timestamp;
    /**
     * Unique identifier of the [Transaction](ctp:api:type:Transaction).
     */
    public string $transactionId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'timestamp' => is_string($value) ? $this->timestamp = $value : parent::assignMember($name, $value),
            'transactionId' => is_string($value) ? $this->transactionId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
