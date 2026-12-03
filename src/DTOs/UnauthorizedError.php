<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class UnauthorizedError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'message',
    ];

    /**
     * Keys of [Stores](ctp:api:type:Store) for which the required permission to modify is missing.
     *
     * This field is returned only for [Cart Discounts](ctp:api:type:CartDiscount).
     */
    public \CommercetoolsSDK\Collections\StringCollection $storesWithoutPermission;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'storesWithoutPermission' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->storesWithoutPermission = new \CommercetoolsSDK\Collections\StringCollection($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
