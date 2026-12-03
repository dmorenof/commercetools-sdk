<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Discount;

final class Group extends \CommercetoolsSDK\DTOs\Base\Resource
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'isActive',
        'key',
        'lastModifiedAt',
        'sortOrder',
        'version',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    public \CommercetoolsSDK\DTOs\CreatedBy $createdBy;
    public \CommercetoolsSDK\DTOs\LocalizedString $description;
    /**
     * A DiscountGroup must be active for its CartDiscounts to be considered during discount application.
     */
    public bool $isActive;
    /**
     * User-defined unique identifier of the DiscountGroup.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\LastModifiedBy $lastModifiedBy;
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    /**
     * Value between `0` and `1` that determines the order in which the CartDiscount from the DiscountGroup is applied; a CartDiscount with a higher value is prioritized.
     *
     * The sort order is unique among all DiscountGroups and CartDiscounts.
     */
    public string $sortOrder;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'isActive' => is_bool($value) ? $this->isActive = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'sortOrder' => is_string($value) ? $this->sortOrder = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
