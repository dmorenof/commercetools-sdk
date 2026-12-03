<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class AddRecurringPaymentAllocationAction extends \CommercetoolsSDK\DTOs\Cart\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'allocation',
        'id',
        'paymentMethod',
    ];

    public \CommercetoolsSDK\DTOs\AllocationDraft $allocation;
    /**
     * Unique identifier of the new [RecurringPaymentAllocation](ctp:api:type:RecurringPaymentAllocation) within the [RecurringPaymentConfiguration](ctp:api:type:RecurringPaymentConfiguration).
     */
    public string $id;
    public \CommercetoolsSDK\DTOs\Payment\MethodReference $paymentMethod;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
