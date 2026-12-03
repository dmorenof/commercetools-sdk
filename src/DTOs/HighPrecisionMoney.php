<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class HighPrecisionMoney extends \CommercetoolsSDK\DTOs\TypedMoney
{
    public const array REQUIRED_FIELDS = [
        'centAmount',
        'currencyCode',
        'fractionDigits',
        'preciseAmount',
        'type',
    ];

    protected const array VALIDATION = [
        'fractionDigits' => [
            'maximum' => 20,
            'format' => 'int32',
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Amount in 1 / (10 ^ `fractionDigits`) of a currency.
     * Format: int64
     */
    public int $preciseAmount;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'preciseAmount' => is_int($value) ? $this->preciseAmount = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
