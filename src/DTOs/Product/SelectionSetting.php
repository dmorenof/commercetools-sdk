<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SelectionSetting extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'active',
        'productSelection',
    ];

    /**
     * Whether all Products assigned to this Product Selection are part of the Store's assortment.
     */
    public bool $active;
    public \CommercetoolsSDK\DTOs\Product\SelectionReference $productSelection;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'active' => is_bool($value) ? $this->active = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
