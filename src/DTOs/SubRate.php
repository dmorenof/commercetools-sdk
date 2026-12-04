<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * It is used to calculate the [taxPortions](/api/projects/carts#taxedprice) field in a Cart or Order.
 */
final class SubRate extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'amount',
        'name',
    ];

    protected const array VALIDATION = [
        'amount' => [
            'minimum' => 0,
            'maximum' => 1,
        ],
    ];

    public float $amount {
        set {
            $this->assigning('amount', $value);
            $this->amount = $value;
        }
    }
    /**
     * Name of the SubRate.
     */
    public string $name;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amount' => is_float($value) ? $this->amount = $value : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
