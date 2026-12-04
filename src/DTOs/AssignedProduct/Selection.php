<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\AssignedProduct;

final class Selection extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'productSelection',
    ];

    /**
     * Date and time (UTC) this assignment was initially created.
     * Format: date-time
     */
    public string $createdAt;
    public \CommercetoolsSDK\DTOs\Product\SelectionReference $productSelection;
    public \CommercetoolsSDK\DTOs\Product\VariantExclusion $variantExclusion;
    public \CommercetoolsSDK\DTOs\Product\VariantSelection $variantSelection;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'createdAt' => is_string($value) ? $this->createdAt = $value : parent::assignMember($name, $value),
            'variantExclusion' => $value instanceof \stdClass ? $this->variantExclusion = new \CommercetoolsSDK\DTOs\Product\VariantExclusion($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
