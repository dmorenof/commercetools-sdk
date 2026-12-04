<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class DiscountValueAbsolute extends \CommercetoolsSDK\DTOs\Cart\DiscountValue
{
    public const array REQUIRED_FIELDS = [
        'money',
        'type',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\Enums\Discount\ApplicationMode $applicationMode;
    /**
     * Cent precision money values in different currencies.
     */
    public \CommercetoolsSDK\Collections\Cart\DiscountValueAbsolute\MoneyCollection $money;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'applicationMode' => is_string($value) ? $this->applicationMode = \CommercetoolsSDK\Enums\Discount\ApplicationMode::from($value) : parent::assignMember($name, $value),
            'money' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->money = new \CommercetoolsSDK\Collections\Cart\DiscountValueAbsolute\MoneyCollection(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\CentPrecisionMoney::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
