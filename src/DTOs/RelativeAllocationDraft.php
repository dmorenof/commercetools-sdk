<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class RelativeAllocationDraft extends \CommercetoolsSDK\DTOs\AllocationDraft
{
    public const array REQUIRED_FIELDS = [
        'percentage',
        'type',
    ];

    protected const array VALIDATION = [
        'percentage' => [
            'minimum' => 1,
            'maximum' => 100,
            'format' => 'int32',
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Percentage of the Order total allocated to the Payment Method. For example, `100` allocates the entire Order total.
     * Format: int32
     */
    public int $percentage {
        set {
            $this->assigning('percentage', $value);
            $this->percentage = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'percentage' => is_int($value) ? $this->percentage = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
