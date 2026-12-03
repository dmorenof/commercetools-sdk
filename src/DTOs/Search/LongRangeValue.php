<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Search;

final class LongRangeValue extends \CommercetoolsSDK\DTOs\Search\QueryExpressionValue
{
    public const array REQUIRED_FIELDS = [
        'field',
    ];

    /**
     * Format: int64
     */
    public int $gt;
    /**
     * Format: int64
     */
    public int $gte;
    /**
     * Format: int64
     */
    public int $lt;
    /**
     * Format: int64
     */
    public int $lte;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'gt' => is_int($value) ? $this->gt = $value : parent::assignMember($name, $value),
            'gte' => is_int($value) ? $this->gte = $value : parent::assignMember($name, $value),
            'lt' => is_int($value) ? $this->lt = $value : parent::assignMember($name, $value),
            'lte' => is_int($value) ? $this->lte = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
