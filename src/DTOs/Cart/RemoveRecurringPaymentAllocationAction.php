<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class RemoveRecurringPaymentAllocationAction extends \CommercetoolsSDK\DTOs\Cart\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'id',
    ];

    /**
     * `id` of the [RecurringPaymentAllocation](ctp:api:type:RecurringPaymentAllocation) to remove.
     */
    public string $id;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
