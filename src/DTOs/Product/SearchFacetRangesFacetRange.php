<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

/**
 * Values for `from` and `to` must be a number or [DateTime](ctp:api:type:DateTime).
 */
final class SearchFacetRangesFacetRange extends \SDKGenerator\Runtime\DTO
{
    /**
     * Starting value of the bucket (inclusive).
     */
    public mixed $from;
    /**
     * Key to assign the bucket.
     */
    public string $key;
    /**
     * Ending value of the bucket (non-inclusive).
     */
    public mixed $to;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
