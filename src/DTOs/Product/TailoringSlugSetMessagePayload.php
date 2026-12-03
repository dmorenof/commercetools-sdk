<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class TailoringSlugSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'product',
        'store',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\LocalizedString $oldSlug;
    public \CommercetoolsSDK\DTOs\Product\Reference $product;
    /**
     * User-defined unique identifier of the Product this Product Tailoring belongs to.
     */
    public string $productKey;
    public \CommercetoolsSDK\DTOs\LocalizedString $slug;
    public \CommercetoolsSDK\DTOs\Store\KeyReference $store;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'productKey' => is_string($value) ? $this->productKey = $value : parent::assignMember($name, $value),
            'store' => $value instanceof \stdClass ? $this->store = new \CommercetoolsSDK\DTOs\Store\KeyReference($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
