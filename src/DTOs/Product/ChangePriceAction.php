<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class ChangePriceAction extends \CommercetoolsSDK\DTOs\Product\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'price',
        'priceId',
    ];

    public \CommercetoolsSDK\DTOs\Price\Draft $price;
    /**
     * The `id` of the Embedded Price to update.
     */
    public string $priceId;
    /**
     * Whether only the staged Embedded Price is updated. If `false`, both the current and staged Embedded Price are updated.
     */
    public bool $staged;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'price' => $value instanceof \stdClass ? $this->price = new \CommercetoolsSDK\DTOs\Price\Draft($value) : parent::assignMember($name, $value),
            'priceId' => is_string($value) ? $this->priceId = $value : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
