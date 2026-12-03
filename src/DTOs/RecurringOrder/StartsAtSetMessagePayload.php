<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\RecurringOrder;

final class StartsAtSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'oldStartsAt',
        'startsAt',
        'type',
    ];

    /**
     * Start date and time of the Recurring Order before the [Set Starts At](ctp:api:type:RecurringOrderSetStartsAtAction) update action.
     * Format: date-time
     */
    public string $oldStartsAt;
    /**
     * Start date and time of the Recurring Order after the [Set Starts At](ctp:api:type:RecurringOrderSetStartsAtAction) update action.
     * Format: date-time
     */
    public string $startsAt;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'oldStartsAt' => is_string($value) ? $this->oldStartsAt = $value : parent::assignMember($name, $value),
            'startsAt' => is_string($value) ? $this->startsAt = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
