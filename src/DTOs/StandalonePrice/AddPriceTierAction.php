<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StandalonePrice;

final class AddPriceTierAction extends \CommercetoolsSDK\DTOs\StandalonePrice\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'tier',
    ];

    public \CommercetoolsSDK\DTOs\Price\TierDraft $tier;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'tier' => $value instanceof \stdClass ? $this->tier = new \CommercetoolsSDK\DTOs\Price\TierDraft($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
