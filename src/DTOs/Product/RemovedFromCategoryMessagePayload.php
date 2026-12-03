<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class RemovedFromCategoryMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'category',
        'staged',
        'type',
    ];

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
