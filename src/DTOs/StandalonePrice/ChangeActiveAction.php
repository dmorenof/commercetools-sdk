<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StandalonePrice;

final class ChangeActiveAction extends \CommercetoolsSDK\DTOs\StandalonePrice\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'active',
    ];

    /**
     * New value to set for the `active` field of the [StandalonePrice](ctp:api:type:StandalonePrice).
     */
    public bool $active;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'active' => is_bool($value) ? $this->active = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
