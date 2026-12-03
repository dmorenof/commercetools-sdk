<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Discount;

final class CodeSetValidFromAction extends \CommercetoolsSDK\DTOs\Discount\CodeUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to set that must be earlier than `validUntil`. If omitted, any existing value is removed.
     * Format: date-time
     */
    public string $validFrom;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'validFrom' => is_string($value) ? $this->validFrom = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
