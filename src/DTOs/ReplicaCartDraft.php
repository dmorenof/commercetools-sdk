<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * Used for [replicating an existing Cart](ctp:api:endpoint:/{projectKey}/carts/replicate:POST) or Order.
 */
final class ReplicaCartDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'reference',
    ];

    /**
     * User-defined unique identifier for the Cart.
     */
    public string $key;
    public \CommercetoolsSDK\DTOs\ReplicaCartDraft\ReferenceDTO $reference;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
