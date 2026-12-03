<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Discount;

final class GroupSetSortOrderAction extends \CommercetoolsSDK\DTOs\Discount\GroupUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'sortOrder',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * New value to set (between `0` and `1`).
     * A CartDiscount with a higher value will be prioritized.
     *
     * If the value is used by another Cart Discount or Discount Group, a [DuplicateField](ctp:api:type:DuplicateFieldError) error is returned.
     */
    public string $sortOrder;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'sortOrder' => is_string($value) ? $this->sortOrder = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
