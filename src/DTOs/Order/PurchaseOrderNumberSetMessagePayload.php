<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class PurchaseOrderNumberSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    /**
     * Purchase order number on the [Order](ctp:api:type:Order) before the [Set Purchase Order Number](ctp:api:type:OrderSetPurchaseOrderNumberAction) update action.
     */
    public string $oldPurchaseOrderNumber;
    /**
     * Purchase order number on the [Order](ctp:api:type:Order) after the [Set Purchase Order Number](ctp:api:type:OrderSetPurchaseOrderNumberAction) update action.
     */
    public string $purchaseOrderNumber;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'oldPurchaseOrderNumber' => is_string($value) ? $this->oldPurchaseOrderNumber = $value : parent::assignMember($name, $value),
            'purchaseOrderNumber' => is_string($value) ? $this->purchaseOrderNumber = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
