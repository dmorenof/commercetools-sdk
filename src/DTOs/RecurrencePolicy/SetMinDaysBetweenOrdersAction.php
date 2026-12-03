<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\RecurrencePolicy;

final class SetMinDaysBetweenOrdersAction extends \CommercetoolsSDK\DTOs\RecurrencePolicy\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const array VALIDATION = [
        'minDaysBetweenOrders' => [
            'minimum' => 1,
            'format' => 'int32',
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to set. Must be greater than `0`.
     * If omitted, any existing value is removed and there is no limit.
     * Format: int32
     */
    public int $minDaysBetweenOrders {
        set {
            $this->assigning('minDaysBetweenOrders', $value);
            $this->minDaysBetweenOrders = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'minDaysBetweenOrders' => is_int($value) ? $this->minDaysBetweenOrders = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
