<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Search;

final class DateTimeRangeValue extends \CommercetoolsSDK\DTOs\Search\QueryExpressionValue
{
    public const array REQUIRED_FIELDS = [
        'field',
    ];

    /**
     * Format: date-time
     */
    public string $gt;
    /**
     * Format: date-time
     */
    public string $gte;
    /**
     * Format: date-time
     */
    public string $lt;
    /**
     * Format: date-time
     */
    public string $lte;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'gt' => is_string($value) ? $this->gt = $value : parent::assignMember($name, $value),
            'gte' => is_string($value) ? $this->gte = $value : parent::assignMember($name, $value),
            'lt' => is_string($value) ? $this->lt = $value : parent::assignMember($name, $value),
            'lte' => is_string($value) ? $this->lte = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
