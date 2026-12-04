<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SearchFacetResultBucketEntry extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'count',
        'key',
    ];

    protected const array VALIDATION = [
        'count' => [
            'format' => 'int32',
        ],
    ];

    /**
     * Number of values in the bucket.
     * Format: int32
     */
    public int $count {
        set {
            $this->assigning('count', $value);
            $this->count = $value;
        }
    }
    /**
     * Key of the bucket.
     */
    public string $key;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'count' => is_int($value) ? $this->count = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
