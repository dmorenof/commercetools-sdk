<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\RecurringOrder;

/**
 * Recurring Orders are automatically assigned the Store and/or Business Unit from the associated Cart.
 */
final class Draft extends \SDKGenerator\Runtime\DTO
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
     * Current version of the referenced [Cart](ctp:api:type:Cart).
     * Format: int64
     */
    public int $cartVersion;
    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    /**
     * Date and time (UTC) when the RecurringOrder will expire.
     * Format: date-time
     */
    public string $expiresAt;
    /**
     * User-defined unique identifier of the [RecurringOrder](ctp:api:type:RecurringOrder).
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    /**
     * Date and time (UTC) when the RecurringOrder will start. When specified, the date and time must be in the future. If not specified, the recurring order will start immediately.
     * Format: date-time
     */
    public string $startsAt;
    public \CommercetoolsSDK\DTOs\State\ResourceIdentifier $state;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'cartVersion' => is_int($value) ? $this->cartVersion = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'expiresAt' => is_string($value) ? $this->expiresAt = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'startsAt' => is_string($value) ? $this->startsAt = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
