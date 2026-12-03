<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class SetCustomerIdAction extends \CommercetoolsSDK\DTOs\Cart\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    /**
     * `id` of an existing [Customer](ctp:api:type:Customer).
     * If the Customer is assigned to a [CustomerGroup](ctp:api:type:CustomerGroup), this update action also sets the value for the `customerGroup` field.
     * If omitted, the update action removes the value for both `customerId` and `customerGroup`.
     */
    public string $customerId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'customerId' => is_string($value) ? $this->customerId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
