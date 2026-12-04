<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class SearchExistsExpression extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'exists',
    ];

    public \CommercetoolsSDK\DTOs\Order\SearchQueryExpressionValue $exists;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'exists' => $value instanceof \stdClass ? $this->exists = new \CommercetoolsSDK\DTOs\Order\SearchQueryExpressionValue($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
