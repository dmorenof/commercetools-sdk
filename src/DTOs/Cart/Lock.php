<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

/**
 * Indicates that the Cart is [locked](/api/carts-orders-overview#lock-a-cart) to prevent changes.
 * Provides metadata about when the lock was created and which
 * [API Client](ctp:api:type:ApiClient) initiated it.
 */
final class Lock extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'clientId',
        'createdAt',
    ];

    /**
     * `id` of the [API Client](ctp:api:type:ApiClient) that locked the Cart.
     */
    public string $clientId;
    /**
     * Date and time (UTC) the Cart was locked.
     * Format: date-time
     */
    public string $createdAt;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'clientId' => is_string($value) ? $this->clientId = $value : parent::assignMember($name, $value),
            'createdAt' => is_string($value) ? $this->createdAt = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
