<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * Draft object to store money in cent amounts for a specific currency.
 */
class Money extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'centAmount',
        'currencyCode',
    ];

    /**
     * Amount in the smallest indivisible unit of a currency, such as:
     *
     * * Cents for EUR and USD, pence for GBP, or centime for CHF (5 CHF is specified as `500`).
     * * The value in the major unit for currencies without minor units, like JPY (5 JPY is specified as `5`).
     *
     * `centAmount` is represented as 64-bit integers. If this limit is exceeded, a [MoneyOverflow](ctp:api:type:MoneyOverflowError) error will be returned.
     * Format: int64
     */
    public int $centAmount;
    /**
     * A currency code compliant with [ISO 4217](https://en.wikipedia.org/wiki/ISO_4217) or a [non-standard currency](ctp:api:type:NonStandardCurrency).
     */
    public string $currencyCode;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'centAmount' => is_int($value) ? $this->centAmount = $value : parent::assignMember($name, $value),
            'currencyCode' => is_string($value) ? $this->currencyCode = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
