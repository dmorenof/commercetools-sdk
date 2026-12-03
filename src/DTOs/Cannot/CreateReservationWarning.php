<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cannot;

final class CreateReservationWarning extends \CommercetoolsSDK\DTOs\WarningObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'message',
        'productId',
        'quantity',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * The ID of the Product for which the reservation could not be created.
     */
    public string $productId;
    /**
     * The quantity for which the reservation could not be created.
     */
    public float $quantity;
    /**
     * The SKU of the Product Variant for which the reservation could not be created.
     */
    public string $sku;
    /**
     * The ID of the Supply Channel for which the reservation could not be created.
     */
    public string $supplyChannel;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'productId' => is_string($value) ? $this->productId = $value : parent::assignMember($name, $value),
            'quantity' => is_float($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            'supplyChannel' => is_string($value) ? $this->supplyChannel = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
