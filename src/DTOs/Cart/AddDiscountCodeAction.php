<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class AddDiscountCodeAction extends \CommercetoolsSDK\DTOs\Cart\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'code',
    ];

    /**
     * `code` of a [DiscountCode](ctp:api:type:DiscountCode).
     */
    public string $code;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'code' => is_string($value) ? $this->code = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
