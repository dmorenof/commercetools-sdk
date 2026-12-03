<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\GraphQL;

final class DuplicatePriceScopeError extends \CommercetoolsSDK\DTOs\GraphQL\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'conflictingPrice',
    ];

    public \CommercetoolsSDK\DTOs\Price $conflictingPrice;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'conflictingPrice' => $value instanceof \stdClass ? $this->conflictingPrice = new \CommercetoolsSDK\DTOs\Price($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
