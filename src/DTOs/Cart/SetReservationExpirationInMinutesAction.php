<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class SetReservationExpirationInMinutesAction extends \CommercetoolsSDK\DTOs\Cart\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'reservationExpirationInMinutes',
    ];

    protected const array VALIDATION = [
        'reservationExpirationInMinutes' => [
            'minimum' => 1,
            'maximum' => 44640,
            'format' => 'int32',
        ],
    ];

    /**
     * Value to set. Must be a positive integer.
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
