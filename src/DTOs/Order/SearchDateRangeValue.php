<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class SearchDateRangeValue extends \CommercetoolsSDK\DTOs\Order\SearchQueryExpressionValue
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
     * Format: date-time
     */
    public string $gte;
    /**
     * Format: date-time
     */
    public string $lte;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'gte' => is_string($value) ? $this->gte = $value : parent::assignMember($name, $value),
            'lte' => is_string($value) ? $this->lte = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
