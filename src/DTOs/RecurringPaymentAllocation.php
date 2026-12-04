<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * Assigns a share of the Order total to a specific [PaymentMethod](ctp:api:type:PaymentMethod).
 */
final class RecurringPaymentAllocation extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'allocation',
        'id',
        'paymentMethod',
    ];

    public \CommercetoolsSDK\DTOs\Allocation $allocation;
    /**
     * Unique identifier of the RecurringPaymentAllocation within the [RecurringPaymentConfiguration](ctp:api:type:RecurringPaymentConfiguration). Use it to remove the allocation with the [Remove RecurringPaymentAllocation](ctp:api:type:CartRemoveRecurringPaymentAllocationAction) update action.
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
