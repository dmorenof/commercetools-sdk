<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Project;

final class SetReleaseExpiredReservationsAction extends \CommercetoolsSDK\DTOs\Project\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'releaseExpiredReservations',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to set.
     */
    public bool $releaseExpiredReservations;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'releaseExpiredReservations' => is_bool($value) ? $this->releaseExpiredReservations = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
