<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SetTaxCategoryAction extends \CommercetoolsSDK\DTOs\Product\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public \CommercetoolsSDK\DTOs\TaxCategory\ResourceIdentifier $taxCategory;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'taxCategory' => $value instanceof \stdClass ? $this->taxCategory = new \CommercetoolsSDK\DTOs\TaxCategory\ResourceIdentifier($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
