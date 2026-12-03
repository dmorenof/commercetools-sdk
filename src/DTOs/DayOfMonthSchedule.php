<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class DayOfMonthSchedule extends \CommercetoolsSDK\DTOs\RecurrencePolicy\Schedule
{
    public const array REQUIRED_FIELDS = [
        'day',
        'type',
    ];

    protected const array VALIDATION = [
        'day' => [
            'minimum' => 1,
            'maximum' => 31,
            'format' => 'int32',
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * The day of the month when the [Recurring Order](ctp:api:type:RecurringOrder) is created.
     * If the value is greater than the number of days in a given month, the order is created on the last day of the month.
     * Format: int32
     */
    public int $day {
        set {
            $this->assigning('day', $value);
            $this->day = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'day' => is_int($value) ? $this->day = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
