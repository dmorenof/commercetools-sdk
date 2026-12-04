<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Quote;

final class RequestDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'cart',
        'cartVersion',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    public \CommercetoolsSDK\DTOs\Cart\ResourceIdentifier $cart;
    /**
     * Current version of the referenced Cart.
     * Format: int64
     */
    public int $cartVersion;
    /**
     * Message from the Buyer included in the Quote Request.
     */
    public string $comment;
    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    /**
     * User-defined unique identifier for the QuoteRequest.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    /**
     * Identifier for a purchase order, usually in a B2B context.
     * The purchase order number is typically entered by the [Buyer](/quotes-overview#buyer).
     *
     * If not provided, the `purchaseOrderNumber` from the referenced [Cart](ctp:api:type:Cart) is used.
     */
    public string $purchaseOrderNumber;
    public \CommercetoolsSDK\DTOs\State\Reference $state;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'cartVersion' => is_int($value) ? $this->cartVersion = $value : parent::assignMember($name, $value),
            'comment' => is_string($value) ? $this->comment = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'purchaseOrderNumber' => is_string($value) ? $this->purchaseOrderNumber = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
