<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Duplicate;

final class PriceScopeError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'conflictingPrice',
        'message',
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
