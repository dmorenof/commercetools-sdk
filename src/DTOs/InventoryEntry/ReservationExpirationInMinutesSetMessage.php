<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\InventoryEntry;

final class ReservationExpirationInMinutesSetMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const array VALIDATION = [
        'newReservationExpirationInMinutes' => [
            'format' => 'int32',
        ],
        'oldReservationExpirationInMinutes' => [
            'format' => 'int32',
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * `reservationExpirationInMinutes` value of the [Inventory Entry](ctp:api:type:InventoryEntry) after the [Set Reservation Expiration In Minutes](ctp:api:type:InventoryEntrySetReservationExpirationInMinutesAction) update action.
     * Format: int32
     */
    public int $newReservationExpirationInMinutes {
        set {
            $this->assigning('newReservationExpirationInMinutes', $value);
            $this->newReservationExpirationInMinutes = $value;
        }
    }
    /**
     * `reservationExpirationInMinutes` value of the [Inventory Entry](ctp:api:type:InventoryEntry) before the [Set Reservation Expiration In Minutes](ctp:api:type:InventoryEntrySetReservationExpirationInMinutesAction) update action.
     * Format: int32
     */
    public int $oldReservationExpirationInMinutes {
        set {
            $this->assigning('oldReservationExpirationInMinutes', $value);
            $this->oldReservationExpirationInMinutes = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'newReservationExpirationInMinutes' => is_int($value) ? $this->newReservationExpirationInMinutes = $value : parent::assignMember($name, $value),
            'oldReservationExpirationInMinutes' => is_int($value) ? $this->oldReservationExpirationInMinutes = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
