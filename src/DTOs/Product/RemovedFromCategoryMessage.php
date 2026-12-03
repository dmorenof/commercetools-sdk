<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class RemovedFromCategoryMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'category',
        'createdAt',
        'id',
        'lastModifiedAt',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'staged',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Category\Reference $category;
    /**
     * Whether the update was only applied to the staged [Product Projection](ctp:api:type:ProductProjection).
     */
    public bool $staged;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
