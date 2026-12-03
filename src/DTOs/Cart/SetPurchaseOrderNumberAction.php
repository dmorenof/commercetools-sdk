<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class SetPurchaseOrderNumberAction extends \CommercetoolsSDK\DTOs\Cart\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    /**
     * Value to set.
     * If omitted, any existing value is removed.
     */
    public string $purchaseOrderNumber;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'purchaseOrderNumber' => is_string($value) ? $this->purchaseOrderNumber = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
