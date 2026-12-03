<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SetPriceKeyAction extends \CommercetoolsSDK\DTOs\Product\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'priceId',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    /**
     * Value to set. If omitted, any existing value is removed.
     *
     * If the value is used by another Embedded Price on the same ProductVariant, a [DuplicatePriceKey](ctp:api:type:DuplicatePriceKeyError) error is returned.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    /**
     * The `id` of the [Price](ctp:api:type:Price) to set the key.
     */
    public string $priceId;
    /**
     * Whether only the staged [Embedded Price](ctp:api:type:Price) is updated. If `false`, both the current and staged Embedded Price are updated.
     */
    public bool $staged;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'priceId' => is_string($value) ? $this->priceId = $value : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
