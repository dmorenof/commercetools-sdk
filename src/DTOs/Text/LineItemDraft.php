<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Text;

final class LineItemDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'name',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[a-zA-Z0-9_-]',
        ],
        'quantity' => [
            'minimum' => 1,
        ],
    ];

    /**
     * Date and time the TextLineItem is added to the [ShoppingList](ctp:api:type:ShoppingList). If not set, the current date and time (UTC) is used.
     * Format: date-time
     */
    public string $addedAt;
    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    public \CommercetoolsSDK\DTOs\LocalizedString $description;
    /**
     * User-defined unique identifier of the TextLineItem. Must be unique per [ShoppingList](ctp:api:type:ShoppingList).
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
    public int $quantity {
        set {
            $this->assigning('quantity', $value);
            $this->quantity = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'addedAt' => is_string($value) ? $this->addedAt = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
