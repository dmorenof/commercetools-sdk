<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\BusinessUnit;

final class SearchResult extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
        'relevance',
    ];

    /**
     * `id` of the [BusinessUnit](ctp:api:type:BusinessUnit) matching the search query.
     */
    public string $id;
    /**
     * How closely this customer matches the search query.
     */
    public float $relevance;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'relevance' => is_float($value) ? $this->relevance = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
