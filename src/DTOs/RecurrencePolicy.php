<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class RecurrencePolicy extends \CommercetoolsSDK\DTOs\Base\Resource
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'key',
        'lastModifiedAt',
        'schedule',
        'version',
    ];

    protected const array VALIDATION = [
        'minDaysBetweenOrders' => [
            'minimum' => 1,
            'format' => 'int32',
        ],
    ];

    public \CommercetoolsSDK\DTOs\CreatedBy $createdBy;
    public \CommercetoolsSDK\DTOs\LocalizedString $description;
    /**
     * User-defined unique identifier of the RecurrencePolicy.
     */
    public string $key;
    public \CommercetoolsSDK\DTOs\LastModifiedBy $lastModifiedBy;
    /**
     * Minimum number of days that must pass since the last Order of a [Recurring Order](ctp:api:type:RecurringOrder) before the [Request Order Now](ctp:api:type:RecurringOrderRequestOrderNowAction) update action is allowed. If not set, there is no limit.
     *
     * This value does not affect the recurrence schedule. For example, a weekly RecurrencePolicy with a value of `30` still creates Orders weekly.
     * The time is measured in multiples of 24 hours from `lastOrderAt` of the Recurring Order, regardless of whether the last Order was created on schedule or early.
     *
     * The limit applies to all Recurring Orders that use this RecurrencePolicy, and changes take effect immediately. It is ignored when the RecurrencePolicy is attached to a Price.
     * Format: int32
     */
    public int $minDaysBetweenOrders {
        set {
            $this->assigning('minDaysBetweenOrders', $value);
            $this->minDaysBetweenOrders = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    public \CommercetoolsSDK\DTOs\RecurrencePolicy\Schedule $schedule;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'minDaysBetweenOrders' => is_int($value) ? $this->minDaysBetweenOrders = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
