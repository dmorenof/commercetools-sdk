<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Taxed;

final class ItemPriceDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'totalGross',
        'totalNet',
    ];

    public \CommercetoolsSDK\DTOs\Money $totalGross;
    public \CommercetoolsSDK\DTOs\Money $totalNet;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'totalGross' => $value instanceof \stdClass ? $this->totalGross = new \CommercetoolsSDK\DTOs\Money($value) : parent::assignMember($name, $value),
            'totalNet' => $value instanceof \stdClass ? $this->totalNet = new \CommercetoolsSDK\DTOs\Money($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
