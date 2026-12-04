<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class StagedPriceDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'value',
    ];

    public \CommercetoolsSDK\DTOs\TypedMoneyDraft $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'value' => $value instanceof \stdClass ? $this->value = new \CommercetoolsSDK\DTOs\TypedMoneyDraft($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
