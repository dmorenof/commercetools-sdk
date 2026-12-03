<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Variant;

final class KeySetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'product',
        'type',
    ];

    /**
     * The key that was set on the Variant.
     */
    public string $key;
    /**
     * The previous key of the Variant.
     */
    public string $oldKey;
    public \CommercetoolsSDK\DTOs\Product\Reference $product;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'oldKey' => is_string($value) ? $this->oldKey = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
