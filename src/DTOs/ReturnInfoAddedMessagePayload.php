<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class ReturnInfoAddedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'returnInfo',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\ReturnInfo $returnInfo;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'returnInfo' => $value instanceof \stdClass ? $this->returnInfo = new \CommercetoolsSDK\DTOs\ReturnInfo($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
