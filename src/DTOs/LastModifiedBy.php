<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class LastModifiedBy extends \CommercetoolsSDK\DTOs\ClientLogging
{
    public const array REQUIRED_FIELDS = [];

    protected const array VALIDATION = [
        'externalUserId' => [
            'maxLength' => 128,
        ],
    ];

    public \CommercetoolsSDK\DTOs\Attribution $attributedTo;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'attributedTo' => $value instanceof \stdClass ? $this->attributedTo = new \CommercetoolsSDK\DTOs\Attribution($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
