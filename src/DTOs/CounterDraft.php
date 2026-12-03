<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class CounterDraft extends \CommercetoolsSDK\DTOs\SkipConfigurationDraft
{
    public const array REQUIRED_FIELDS = [
        'totalToSkip',
        'type',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Number of Orders that will be skipped.
     */
    public int $totalToSkip;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'totalToSkip' => is_int($value) ? $this->totalToSkip = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
