<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class ScoreShippingRateInputDraft extends \CommercetoolsSDK\DTOs\ShippingRateInputDraft
{
    public const array REQUIRED_FIELDS = [
        'score',
        'type',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Abstract value for categorizing a Cart.
     * Format: int64
     */
    public int $score;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'score' => is_int($value) ? $this->score = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
