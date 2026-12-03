<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Variant;

final class ImageAddedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'image',
        'product',
        'staged',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Image $image;
    public \CommercetoolsSDK\DTOs\Product\Reference $product;
    /**
     * Whether the update was only applied to the staged Variant.
     */
    public bool $staged;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'image' => $value instanceof \stdClass ? $this->image = new \CommercetoolsSDK\DTOs\Image($value) : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
