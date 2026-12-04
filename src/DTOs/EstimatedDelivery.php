<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * Estimated time window during which a shipment is expected to be delivered.
 * The window is anchored to the selected Shipping Method and the shipping destination.
 */
final class EstimatedDelivery extends \SDKGenerator\Runtime\DTO
{
    /**
     * Date and time (UTC) of the earliest expected delivery.
     * Format: date-time
     */
    public string $from;
    /**
     * Date and time (UTC) of the latest expected delivery.
     * When both `from` and `until` are set, `until` must be equal to or later than `from`.
     * Format: date-time
     */
    public string $until;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'from' => is_string($value) ? $this->from = $value : parent::assignMember($name, $value),
            'until' => is_string($value) ? $this->until = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
