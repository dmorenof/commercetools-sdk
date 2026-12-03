<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class StoreSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Store\KeyReference $store;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'store' => $value instanceof \stdClass ? $this->store = new \CommercetoolsSDK\DTOs\Store\KeyReference($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
