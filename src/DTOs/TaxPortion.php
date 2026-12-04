<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * The tax portions are calculated from the [TaxRates](ctp:api:type:TaxRate).
 * If a Tax Rate has [SubRates](ctp:api:type:SubRate), they are used and can be identified by name.
 * Tax portions from Line Items with the same `rate` and `name` are accumulated to the same tax portion.
 */
final class TaxPortion extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'amount',
        'rate',
    ];

    protected const array VALIDATION = [
        'rate' => [
            'minimum' => 0,
            'maximum' => 1,
        ],
    ];

    public \CommercetoolsSDK\DTOs\CentPrecisionMoney $amount;
    /**
     * Name of the tax portion.
     */
    public string $name;
    /**
     * A number in the range 0-1.
     */
    public float $rate {
        set {
            $this->assigning('rate', $value);
            $this->rate = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amount' => $value instanceof \stdClass ? $this->amount = new \CommercetoolsSDK\DTOs\CentPrecisionMoney($value) : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'rate' => is_float($value) ? $this->rate = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
