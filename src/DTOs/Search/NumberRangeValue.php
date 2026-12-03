<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Search;

final class NumberRangeValue extends \CommercetoolsSDK\DTOs\Search\QueryExpressionValue
{
    public const array REQUIRED_FIELDS = [
        'field',
    ];

    /**
     * Format: float
     */
    public float $gt;
    /**
     * Format: float
     */
    public float $gte;
    /**
     * Format: float
     */
    public float $lt;
    /**
     * Format: float
     */
    public float $lte;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'gt' => is_float($value) ? $this->gt = $value : parent::assignMember($name, $value),
            'gte' => is_float($value) ? $this->gte = $value : parent::assignMember($name, $value),
            'lt' => is_float($value) ? $this->lt = $value : parent::assignMember($name, $value),
            'lte' => is_float($value) ? $this->lte = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
