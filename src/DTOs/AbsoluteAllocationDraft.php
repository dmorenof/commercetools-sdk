<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class AbsoluteAllocationDraft extends \CommercetoolsSDK\DTOs\AllocationDraft
{
    public const array REQUIRED_FIELDS = [
        'amount',
        'type',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\HighPrecisionMoneyDraft $amount;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amount' => $value instanceof \stdClass ? $this->amount = new \CommercetoolsSDK\DTOs\HighPrecisionMoneyDraft($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
