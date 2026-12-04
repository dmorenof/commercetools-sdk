<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Discount;

final class CodeInfo extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'discountCode',
        'state',
    ];

    public \CommercetoolsSDK\DTOs\Discount\CodeReference $discountCode;
    public \CommercetoolsSDK\Enums\Discount\CodeState $state;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'state' => is_string($value) ? $this->state = \CommercetoolsSDK\Enums\Discount\CodeState::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
