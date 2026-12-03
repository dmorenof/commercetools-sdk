<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Agent;

final class QuoteRequestCreationFailedError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'cartId',
        'code',
        'message',
    ];

    /**
     * `id` of the orphaned Cart, for retry or cleanup.
     */
    public string $cartId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'cartId' => is_string($value) ? $this->cartId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
