<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\GraphQL;

final class AgentQuoteRequestCreationFailedError extends \CommercetoolsSDK\DTOs\GraphQL\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'cartId',
        'code',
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
