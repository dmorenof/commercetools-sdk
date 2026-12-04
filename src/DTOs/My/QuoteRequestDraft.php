<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

final class QuoteRequestDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'cartId',
        'cartVersion',
    ];

    /**
     * `id` of the Cart from which the Quote Request is created. Carts with [Discount Codes](ctp:api:type:DiscountCode) and Carts with `Multiple` [ShippingMode](ctp:api:type:ShippingMode) are not supported.
     * The Cart must have a `shippingAddress` defined, otherwise an [InvalidOperation](ctp:api:type:InvalidOperationError) error is returned when [creating a Quote Request](ctp:api:endpoint:/{projectKey}/me/quote-requests:POST).
     */
    public string $cartId;
    /**
     * Current version of the Cart.
     * Format: int64
     */
    public int $cartVersion;
    /**
     * Message from the Buyer included in the Quote Request.
     */
    public string $comment;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'cartId' => is_string($value) ? $this->cartId = $value : parent::assignMember($name, $value),
            'cartVersion' => is_int($value) ? $this->cartVersion = $value : parent::assignMember($name, $value),
            'comment' => is_string($value) ? $this->comment = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
