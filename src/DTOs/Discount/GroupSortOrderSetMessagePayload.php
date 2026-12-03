<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Discount;

final class GroupSortOrderSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    /**
     * `sortOrder` value of the [DiscountGroup](ctp:api:type:DiscountGroup) before the [Set SortOrder](ctp:api:type:DiscountGroupSetSortOrderAction) update action.
     */
    public string $oldSortOrder;
    /**
     * `sortOrder` value of the [DiscountGroup](ctp:api:type:DiscountGroup) after the [Set SortOrder](ctp:api:type:DiscountGroupSetSortOrderAction) update action.
     */
    public string $sortOrder;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'oldSortOrder' => is_string($value) ? $this->oldSortOrder = $value : parent::assignMember($name, $value),
            'sortOrder' => is_string($value) ? $this->sortOrder = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
