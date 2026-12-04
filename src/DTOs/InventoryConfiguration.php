<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * Inventory configuration settings for a Project.
 */
final class InventoryConfiguration extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'releaseExpiredReservations',
    ];

    protected const array VALIDATION = [
        'reservationExpirationInMinutes' => [
            'minimum' => 1,
            'maximum' => 44640,
            'format' => 'int32',
        ],
    ];

    /**
     * Whether [Reservations](ctp:api:type:Reservation) are marked as `Expired` once their
     * `reservationExpirationInMinutes` is reached. The reserved inventory is then made available. If set to `false`, tracking Line Items with expired reservations becomes your responsibility.
     */
    public bool $releaseExpiredReservations;
    /**
     * The number of minutes after which a [Reservation](ctp:api:type:Reservation) expires. To use the [ReserveOnCart](ctp:api:type:InventoryMode) inventory mode, this field must be set.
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
            'releaseExpiredReservations' => is_bool($value) ? $this->releaseExpiredReservations = $value : parent::assignMember($name, $value),
            'reservationExpirationInMinutes' => is_int($value) ? $this->reservationExpirationInMinutes = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
