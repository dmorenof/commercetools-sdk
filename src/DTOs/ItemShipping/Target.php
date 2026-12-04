<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\ItemShipping;

/**
 * Determines the address (as a reference to an address in `itemShippingAddresses`) and the quantity shipped to the address.
 *
 * If multiple shipping addresses are present for a Line Item or Custom Line Item, sub-quantities must be specified.
 * An array of addresses and sub-quantities is stored per Line Item or Custom Line Item.
 */
final class Target extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'addressKey',
        'quantity',
    ];

    /**
     * Key of the address in the [Cart](ctp:api:type:Cart) `itemShippingAddresses`.
     * Duplicate address keys are not allowed.
     */
    public string $addressKey;
    /**
     * Quantity of Line Items or Custom Line Items shipped to the address with the specified `addressKey`.
     *
     * If a quantity is updated to `0` when defining [ItemShippingDetailsDraft](ctp:api:type:ItemShippingDetailsDraft), the `targets` are removed from a Line Item or Custom Line Item in the resulting [ItemShippingDetails](ctp:api:type:ItemShippingDetails).
     * Format: int64
     */
    public int $quantity;
    /**
     * User-defined unique identifier of the Shipping Method in a Cart with `Multiple` [ShippingMode](ctp:api:type:ShippingMode).
     *
     * It connects Line Item or Custom Line Item quantities with individual Shipping Methods.
     *
     * Required when the Cart has `Multiple` [ShippingMode](ctp:api:type:ShippingMode). Omitting this field in that case returns an [InvalidOperation](ctp:api:type:InvalidOperationError) error.
     */
    public string $shippingMethodKey;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'addressKey' => is_string($value) ? $this->addressKey = $value : parent::assignMember($name, $value),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            'shippingMethodKey' => is_string($value) ? $this->shippingMethodKey = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
