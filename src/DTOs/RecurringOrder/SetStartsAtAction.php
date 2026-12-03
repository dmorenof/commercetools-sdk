<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\RecurringOrder;

final class SetStartsAtAction extends \CommercetoolsSDK\DTOs\RecurringOrder\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'startsAt',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Date and time (UTC) the [Recurring Order](ctp:api:type:RecurringOrder) should be started. The date and time must be in the future.
     * Format: date-time
     */
    public string $startsAt;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'startsAt' => is_string($value) ? $this->startsAt = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
