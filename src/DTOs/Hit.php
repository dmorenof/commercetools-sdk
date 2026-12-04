<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class Hit extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
        'version',
    ];

    protected const array VALIDATION = [
        'relevance' => [
            'minimum' => 0,
            'maximum' => 1,
        ],
    ];

    /**
     * Unique identifier of the Order.
     */
    public string $id;
    /**
     * The higher the value is, the more relevant the hit is for the search request.
     * Format: float
     */
    public float $relevance {
        set {
            $this->assigning('relevance', $value);
            $this->relevance = $value;
        }
    }
    /**
     * Current version of the Order.
     * Format: int64
     */
    public int $version;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'relevance' => is_float($value) ? $this->relevance = $value : parent::assignMember($name, $value),
            'version' => is_int($value) ? $this->version = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
