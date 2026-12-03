<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class TailoringKeySetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'product',
        'store',
        'type',
    ];

    /**
     * `key` value of the [ProductTailoring](ctp:api:type:ProductTailoring) after the [Set Key](ctp:api:type:ProductTailoringSetKeyAction) update action.
     */
    public string $key;
    /**
     * `key` value of the [ProductTailoring](ctp:api:type:ProductTailoring) before the [Set Key](ctp:api:type:ProductTailoringSetKeyAction) update action.
     */
    public string $oldKey;
    public \CommercetoolsSDK\DTOs\Product\Reference $product;
    /**
     * User-defined unique identifier of the Product this Product Tailoring belongs to.
     */
    public string $productKey;
    public \CommercetoolsSDK\DTOs\Store\KeyReference $store;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'oldKey' => is_string($value) ? $this->oldKey = $value : parent::assignMember($name, $value),
            'productKey' => is_string($value) ? $this->productKey = $value : parent::assignMember($name, $value),
            'store' => $value instanceof \stdClass ? $this->store = new \CommercetoolsSDK\DTOs\Store\KeyReference($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
