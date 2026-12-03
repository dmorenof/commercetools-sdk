<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\RecurringOrder;

final class StartsAtSetMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'oldStartsAt',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'startsAt',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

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
