<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Discount;

final class GroupSetIsActiveAction extends \CommercetoolsSDK\DTOs\Discount\GroupUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'isActive',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * New value to set.
     *
     * A DiscountGroup must be active for its CartDiscounts to be considered during discount application.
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
