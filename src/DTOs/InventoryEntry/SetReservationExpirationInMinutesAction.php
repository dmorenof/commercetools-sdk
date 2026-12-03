<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\InventoryEntry;

final class SetReservationExpirationInMinutesAction extends \CommercetoolsSDK\DTOs\InventoryEntry\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const array VALIDATION = [
        'reservationExpirationInMinutes' => [
            'minimum' => 1,
            'maximum' => 44640,
            'format' => 'int32',
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to set, must be a positive integer. If omitted, any existing value is removed.
     * Format: int32
     */
    public int $reservationExpirationInMinutes {
        set {
            $this->assigning('reservationExpirationInMinutes', $value);
            $this->reservationExpirationInMinutes = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'reservationExpirationInMinutes' => is_int($value) ? $this->reservationExpirationInMinutes = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
