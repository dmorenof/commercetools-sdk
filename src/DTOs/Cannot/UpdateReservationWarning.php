<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cannot;

final class UpdateReservationWarning extends \CommercetoolsSDK\DTOs\WarningObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'lineItemId',
        'message',
        'productId',
        'requestedQuantity',
        'reservedQuantity',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * The ID of the Line Item.
     */
    public string $lineItemId;
    /**
     * The ID of the Product associated with the Line Item.
     */
    public string $productId;
    /**
     * The quantity that was requested for the Line Item.
     */
    public float $requestedQuantity;
    /**
     * The quantity that remains reserved for the Line Item.
     */
    public float $reservedQuantity;
    /**
     * The SKU of the Product Variant associated with the Line Item.
     */
    public string $sku;
    /**
     * The ID of the Supply Channel associated with the reservation.
     */
    public string $supplyChannel;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'lineItemId' => is_string($value) ? $this->lineItemId = $value : parent::assignMember($name, $value),
            'productId' => is_string($value) ? $this->productId = $value : parent::assignMember($name, $value),
            'requestedQuantity' => is_float($value) ? $this->requestedQuantity = $value : parent::assignMember($name, $value),
            'reservedQuantity' => is_float($value) ? $this->reservedQuantity = $value : parent::assignMember($name, $value),
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            'supplyChannel' => is_string($value) ? $this->supplyChannel = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
