<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class SetAnonymousIdAction extends \CommercetoolsSDK\DTOs\Cart\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    /**
     * Value to set.
     * If omitted, any existing value is removed.
     */
    public string $anonymousId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'anonymousId' => is_string($value) ? $this->anonymousId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
