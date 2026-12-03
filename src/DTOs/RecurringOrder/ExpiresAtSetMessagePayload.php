<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\RecurringOrder;

final class ExpiresAtSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'newExpiresAt',
        'oldExpiresAt',
        'type',
    ];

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
