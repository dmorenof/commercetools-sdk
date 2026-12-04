<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\GraphQL;

/**
 * Represents the location within your query where the error occurred.
 */
final class ErrorLocation extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'column',
        'line',
    ];

    /**
     * Position in `line` where the error occurred.
     * Format: int64
     */
    public int $column;
    /**
     * Line number of the query where the error occurred.
     * Format: int64
     */
    public int $line;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'column' => is_int($value) ? $this->column = $value : parent::assignMember($name, $value),
            'line' => is_int($value) ? $this->line = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
