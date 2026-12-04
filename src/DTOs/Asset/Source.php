<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Asset;

/**
 * Representation of an [Asset](#asset) in a specific format, for example a video in a certain encoding, or an image in a certain resolution.
 */
final class Source extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'uri',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    /**
     * Indicates the type of content, for example `application/pdf`.
     */
    public string $contentType;
    public \CommercetoolsSDK\DTOs\Asset\Dimensions $dimensions;
    /**
     * User-defined identifier of the AssetSource. Must be unique per [Asset](ctp:api:type:Asset).
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    /**
     * URI of the AssetSource.
     */
    public string $uri;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'contentType' => is_string($value) ? $this->contentType = $value : parent::assignMember($name, $value),
            'dimensions' => $value instanceof \stdClass ? $this->dimensions = new \CommercetoolsSDK\DTOs\Asset\Dimensions($value) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'uri' => is_string($value) ? $this->uri = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
