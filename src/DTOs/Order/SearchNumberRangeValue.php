<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class SearchNumberRangeValue extends \CommercetoolsSDK\DTOs\Order\SearchQueryExpressionValue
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
     * Format: float
     */
    public float $gte;
    /**
     * Format: float
     */
    public float $lte;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'gte' => is_float($value) ? $this->gte = $value : parent::assignMember($name, $value),
            'lte' => is_float($value) ? $this->lte = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
