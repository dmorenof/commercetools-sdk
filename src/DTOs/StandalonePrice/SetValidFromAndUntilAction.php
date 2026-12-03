<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StandalonePrice;

final class SetValidFromAndUntilAction extends \CommercetoolsSDK\DTOs\StandalonePrice\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    /**
     * Value to set.
     * If omitted, any existing value is removed.
     * Format: date-time
     */
    public string $validFrom;
    /**
     * Value to set.
     * If omitted, any existing value is removed.
     * Format: date-time
     */
    public string $validUntil;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'validFrom' => is_string($value) ? $this->validFrom = $value : parent::assignMember($name, $value),
            'validUntil' => is_string($value) ? $this->validUntil = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
