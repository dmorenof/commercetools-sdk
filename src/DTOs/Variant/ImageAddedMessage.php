<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Variant;

final class ImageAddedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'image',
        'lastModifiedAt',
        'product',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'staged',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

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
