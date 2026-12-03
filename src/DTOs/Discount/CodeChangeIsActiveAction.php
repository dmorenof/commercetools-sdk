<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Discount;

final class CodeChangeIsActiveAction extends \CommercetoolsSDK\DTOs\Discount\CodeUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'isActive',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * New value to set. Set to `true` to activate the DiscountCode for all matching Discounts.
     */
    public bool $isActive;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'isActive' => is_bool($value) ? $this->isActive = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
