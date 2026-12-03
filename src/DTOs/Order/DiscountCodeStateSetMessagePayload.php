<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class DiscountCodeStateSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'discountCode',
        'state',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Discount\CodeReference $discountCode;
    public \CommercetoolsSDK\Enums\Discount\CodeState $oldState;
    public \CommercetoolsSDK\Enums\Discount\CodeState $state;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'oldState' => is_string($value) ? $this->oldState = \CommercetoolsSDK\Enums\Discount\CodeState::from($value) : parent::assignMember($name, $value),
            'state' => is_string($value) ? $this->state = \CommercetoolsSDK\Enums\Discount\CodeState::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
