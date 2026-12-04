<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\BusinessUnit;

final class IndexingProgress extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'estimatedTotal',
        'failed',
        'indexed',
    ];

    protected const array VALIDATION = [
        'estimatedTotal' => [
            'format' => 'int32',
        ],
        'failed' => [
            'format' => 'int32',
        ],
        'indexed' => [
            'format' => 'int32',
        ],
    ];

    /**
     * The estimated total number of Business Units to be indexed.
     * Format: int32
     */
    public int $estimatedTotal {
        set {
            $this->assigning('estimatedTotal', $value);
            $this->estimatedTotal = $value;
        }
    }
    /**
     * The number of Business Units that failed to be indexed.
     * Format: int32
     */
    public int $failed {
        set {
            $this->assigning('failed', $value);
            $this->failed = $value;
        }
    }
    /**
     * The number of Business Units successfully indexed.
     * Format: int32
     */
    public int $indexed {
        set {
            $this->assigning('indexed', $value);
            $this->indexed = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'estimatedTotal' => is_int($value) ? $this->estimatedTotal = $value : parent::assignMember($name, $value),
            'failed' => is_int($value) ? $this->failed = $value : parent::assignMember($name, $value),
            'indexed' => is_int($value) ? $this->indexed = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
