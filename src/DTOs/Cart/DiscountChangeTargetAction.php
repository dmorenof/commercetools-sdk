<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class DiscountChangeTargetAction extends \CommercetoolsSDK\DTOs\Cart\DiscountUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'target',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Cart\DiscountTarget $target;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'target' => $value instanceof \stdClass ? $this->target = new \CommercetoolsSDK\DTOs\Cart\DiscountTarget($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
