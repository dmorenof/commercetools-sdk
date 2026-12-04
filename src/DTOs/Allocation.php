<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * Share of the Order total that a [RecurringPaymentAllocation](ctp:api:type:RecurringPaymentAllocation) covers.
 */
class Allocation extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'type';
    public const array DISCRIMINATOR_MAPPING = [
        'Absolute' => 'CommercetoolsSDK\\DTOs\\AbsoluteAllocation',
        'AbsoluteAllocation' => 'CommercetoolsSDK\\DTOs\\AbsoluteAllocation',
        'Relative' => 'CommercetoolsSDK\\DTOs\\RelativeAllocation',
        'RelativeAllocation' => 'CommercetoolsSDK\\DTOs\\RelativeAllocation',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Type of the Allocation.
     */
    public string $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
