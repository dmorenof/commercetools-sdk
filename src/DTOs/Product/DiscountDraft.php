<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class DiscountDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'isActive',
        'name',
        'predicate',
        'sortOrder',
        'value',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    public \CommercetoolsSDK\DTOs\LocalizedString $description;
    /**
     * Whether to activate the ProductDiscount. To deactivate it even though the `predicate` matches, set to `false`.
     */
    public bool $isActive;
    /**
     * User-defined unique identifier for the ProductDiscount.
     *
     * If the value is used by another Product Discount, a [DuplicateField](ctp:api:type:DuplicateFieldError) error is returned.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    /**
     * Valid [ProductDiscount predicate](/api/projects/predicates#productdiscount-predicates).
     */
    public string $predicate;
    /**
     * Decimal value between 0 and 1 (passed as String literal) that defines the order of ProductDiscounts to apply in case more than one is applicable and active. A ProductDiscount with a higher `sortOrder` is prioritized.
     *
     * If the value is used by another Product Discount, a [DuplicateField](ctp:api:type:DuplicateFieldError) error is returned.
     */
    public string $sortOrder;
    /**
     * Date and time (UTC) from which the Discount is effective.
     * Take [Eventual Consistency](/api/general-concepts#eventual-consistency) into account for calculated discount values.
     * Format: date-time
     */
    public string $validFrom;
    /**
     * Date and time (UTC) until which the Discount is effective.
     * Take [Eventual Consistency](/api/general-concepts#eventual-consistency) into account for calculated undiscounted values.
     * Format: date-time
     */
    public string $validUntil;
    public \CommercetoolsSDK\DTOs\Product\DiscountValueDraft $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'isActive' => is_bool($value) ? $this->isActive = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'predicate' => is_string($value) ? $this->predicate = $value : parent::assignMember($name, $value),
            'sortOrder' => is_string($value) ? $this->sortOrder = $value : parent::assignMember($name, $value),
            'validFrom' => is_string($value) ? $this->validFrom = $value : parent::assignMember($name, $value),
            'validUntil' => is_string($value) ? $this->validUntil = $value : parent::assignMember($name, $value),
            'value' => $value instanceof \stdClass ? $this->value = new \CommercetoolsSDK\DTOs\Product\DiscountValueDraft($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
