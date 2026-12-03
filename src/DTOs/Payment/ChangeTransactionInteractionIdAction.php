<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class ChangeTransactionInteractionIdAction extends \CommercetoolsSDK\DTOs\Payment\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'interactionId',
        'transactionId',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * New value to set.
     */
    public string $interactionId;
    /**
     * Unique identifier of the [Transaction](ctp:api:type:Transaction).
     */
    public string $transactionId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'interactionId' => is_string($value) ? $this->interactionId = $value : parent::assignMember($name, $value),
            'transactionId' => is_string($value) ? $this->transactionId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
