<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class SearchLongRangeValue extends \CommercetoolsSDK\DTOs\Order\SearchQueryExpressionValue
{
    public const array REQUIRED_FIELDS = [
        'field',
    ];

    protected const array VALIDATION = [
        'boost' => [
            'format' => 'int32',
        ],
    ];

    /**
     * Format: int64
     */
    public int $gte;
    /**
     * Format: int64
     */
    public int $lte;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'gte' => is_int($value) ? $this->gte = $value : parent::assignMember($name, $value),
            'lte' => is_int($value) ? $this->lte = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
