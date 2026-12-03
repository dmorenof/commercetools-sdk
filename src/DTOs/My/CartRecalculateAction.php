<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

final class CartRecalculateAction extends \CommercetoolsSDK\DTOs\My\CartUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * - Leave empty or set as `false` to update only the Prices and TaxRates of the Line Items. Prices inside the `variant` are only updated if `updateProductData` is `true`.
     * - Set as `true` to update the Product data (such as `name`, `variant`, `productType`, and Product Attributes) of the Line Items.
     */
    public bool $updateProductData;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'updateProductData' => is_bool($value) ? $this->updateProductData = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
