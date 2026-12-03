<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\RecurringOrder;

final class Active extends \CommercetoolsSDK\DTOs\RecurringOrder\StateDraft
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    /**
     * If set, the Recurring Order will automatically resume at the date and time (UTC) specified.
     * Format: date-time
     */
    public string $resumesAt;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'resumesAt' => is_string($value) ? $this->resumesAt = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
