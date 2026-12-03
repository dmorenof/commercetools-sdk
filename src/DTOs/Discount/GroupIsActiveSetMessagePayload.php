<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Discount;

final class GroupIsActiveSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    /**
     * `isActive` value of the [DiscountGroup](ctp:api:type:DiscountGroup) after the [Set IsActive](ctp:api:type:DiscountGroupSetIsActiveAction) update action.
     */
    public bool $isActive;
    /**
     * `isActive` value of the [DiscountGroup](ctp:api:type:DiscountGroup) before the [Set IsActive](ctp:api:type:DiscountGroupSetIsActiveAction) update action.
     */
    public bool $oldIsActive;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'isActive' => is_bool($value) ? $this->isActive = $value : parent::assignMember($name, $value),
            'oldIsActive' => is_bool($value) ? $this->oldIsActive = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
