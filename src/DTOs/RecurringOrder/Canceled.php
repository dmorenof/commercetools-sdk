<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\RecurringOrder;

final class Canceled extends \CommercetoolsSDK\DTOs\RecurringOrder\StateDraft
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    /**
     * The reason for the cancelation.
     */
    public string $reason;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'reason' => is_string($value) ? $this->reason = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
