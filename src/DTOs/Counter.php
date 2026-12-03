<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class Counter extends \CommercetoolsSDK\DTOs\SkipConfiguration
{
    public const array REQUIRED_FIELDS = [
        'skipped',
        'totalToSkip',
        'type',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Date and time (UTC) when the last Order creation was skipped.
     * Format: date-time
     */
    public string $lastSkippedAt;
    /**
     * Number of Orders that were already skipped.
     */
    public int $skipped;
    /**
     * Number of Orders that will be skipped.
     */
    public int $totalToSkip;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'lastSkippedAt' => is_string($value) ? $this->lastSkippedAt = $value : parent::assignMember($name, $value),
            'skipped' => is_int($value) ? $this->skipped = $value : parent::assignMember($name, $value),
            'totalToSkip' => is_int($value) ? $this->totalToSkip = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
