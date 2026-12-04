<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class Image extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'dimensions',
        'url',
    ];

    public \CommercetoolsSDK\DTOs\ImageDimensions $dimensions;
    /**
     * Custom label for the image.
     */
    public string $label;
    /**
     * URL of the image in its original size that must be unique within a single [ProductVariant](ctp:api:type:ProductVariant).
     */
    public string $url;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'dimensions' => $value instanceof \stdClass ? $this->dimensions = new \CommercetoolsSDK\DTOs\ImageDimensions($value) : parent::assignMember($name, $value),
            'label' => is_string($value) ? $this->label = $value : parent::assignMember($name, $value),
            'url' => is_string($value) ? $this->url = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
