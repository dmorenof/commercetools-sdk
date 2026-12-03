<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Variant;

final class BulkUpdateSuccessResult extends \CommercetoolsSDK\DTOs\Variant\BulkUpdateResult
{
    public const array REQUIRED_FIELDS = [
        'resource',
        'status',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Variant\BulkUpdateResource $resource;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'resource' => $value instanceof \stdClass ? $this->resource = new \CommercetoolsSDK\DTOs\Variant\BulkUpdateResource($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
