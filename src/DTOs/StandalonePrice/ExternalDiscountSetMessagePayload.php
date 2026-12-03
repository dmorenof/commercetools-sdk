<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StandalonePrice;

final class ExternalDiscountSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Discounted\Price $discounted;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'discounted' => $value instanceof \stdClass ? $this->discounted = new \CommercetoolsSDK\DTOs\Discounted\Price($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
