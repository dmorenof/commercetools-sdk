<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\RecurringOrder;

final class ExpiresAtSetMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'newExpiresAt',
        'oldExpiresAt',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Expiration date and time of the Recurring Order after the [Set Expires At](ctp:api:type:RecurringOrderSetExpiresAtAction) update action.
     * Format: date-time
     */
    public string $newExpiresAt;
    /**
     * Expiration date and time of the Recurring Order before the [Set Expires At](ctp:api:type:RecurringOrderSetExpiresAtAction) update action.
     * Format: date-time
     */
    public string $oldExpiresAt;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'newExpiresAt' => is_string($value) ? $this->newExpiresAt = $value : parent::assignMember($name, $value),
            'oldExpiresAt' => is_string($value) ? $this->oldExpiresAt = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
