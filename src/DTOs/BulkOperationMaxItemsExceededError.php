<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class BulkOperationMaxItemsExceededError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'limit',
        'message',
        'provided',
    ];

    protected const array VALIDATION = [
        'limit' => [
            'format' => 'int32',
        ],
        'provided' => [
            'format' => 'int32',
        ],
    ];

    /**
     * Maximum number of items allowed in a single bulk request.
     * Format: int32
     */
    public int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    /**
     * Number of items provided in the request.
     * Format: int32
     */
    public int $provided {
        set {
            $this->assigning('provided', $value);
            $this->provided = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'limit' => is_int($value) ? $this->limit = $value : parent::assignMember($name, $value),
            'provided' => is_int($value) ? $this->provided = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
