<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class SetTransactionCustomTypeAction extends \CommercetoolsSDK\DTOs\Payment\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'transactionId',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Field\Container $fields;
    /**
     * Unique identifier of the [Transaction](ctp:api:type:Transaction). If the specified `transactionId` does not exist, the request will fail with an [InvalidOperation](ctp:api:type:InvalidOperationError) error.
     */
    public string $transactionId;
    public \CommercetoolsSDK\DTOs\Type\ResourceIdentifier $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'transactionId' => is_string($value) ? $this->transactionId = $value : parent::assignMember($name, $value),
            'type' => $value instanceof \stdClass ? $this->type = new \CommercetoolsSDK\DTOs\Type\ResourceIdentifier($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
