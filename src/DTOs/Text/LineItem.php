<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Text;

/**
 * TextLineItems are Line Items that use text values instead of references to Products.
 */
final class LineItem extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'addedAt',
        'id',
        'name',
        'quantity',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[a-zA-Z0-9_-]',
        ],
    ];

    /**
     * Date and time (UTC) the TextLineItem was added to the [ShoppingList](ctp:api:type:ShoppingList).
     * Format: date-time
     */
    public string $addedAt;
    public \CommercetoolsSDK\DTOs\Custom\Fields $custom;
    public \CommercetoolsSDK\DTOs\LocalizedString $description;
    /**
     * Unique identifier of the TextLineItem.
     */
    public string $id;
    /**
     * User-defined identifier of the TextLineItem. It is unique per [ShoppingList](ctp:api:type:ShoppingList).
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    /**
     * Number of entries in the TextLineItem.
     * Format: int64
     */
    public int $quantity;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'addedAt' => is_string($value) ? $this->addedAt = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
