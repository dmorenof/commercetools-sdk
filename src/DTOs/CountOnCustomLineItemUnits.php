<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class CountOnCustomLineItemUnits extends \CommercetoolsSDK\DTOs\PatternComponent
{
    public const array REQUIRED_FIELDS = [
        'predicate',
        'type',
    ];

    protected const array VALIDATION = [
        'maxCount' => [
            'minimum' => 1,
        ],
        'minCount' => [
            'minimum' => 0,
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Number of units of a Custom Line Item to exclude on every application of the Discount.
     *
     * Set only when configuring the `targetPattern`.
     *
     * The units matched first (satisfying the pattern component) will be excluded from the resulting set.
     * The `minCount`and `maxCount` are considered only after the exclusion. Pattern components are matched only if any further units satisfying the pattern component exist.
     * For example, if 5 jeans are required but only 3 should be discounted, the `excludeCount` value must be 2.
     */
    public int $excludeCount;
    /**
     * Maximum number of units of a Custom Line Item that match the predicate.
     * There might be more units matching the predicate, but they will not be participating to the resulting set.
     *
     * The value must be greater than or equal to `minCount`.
     * If not provided, the component will match all units that satisfy the predicate.
     */
    public int $maxCount {
        set {
            $this->assigning('maxCount', $value);
            $this->maxCount = $value;
        }
    }
    /**
     * Minimum number of units of a Custom Line Item that match the predicate.
     */
    public int $minCount {
        set {
            $this->assigning('minCount', $value);
            $this->minCount = $value;
        }
    }
    /**
     * Valid [CustomLineItem predicate](/api/projects/predicates#customlineitem-field-identifiers) that determines the units participating in the Discount.
     */
    public string $predicate;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'excludeCount' => is_int($value) ? $this->excludeCount = $value : parent::assignMember($name, $value),
            'maxCount' => is_int($value) ? $this->maxCount = $value : parent::assignMember($name, $value),
            'minCount' => is_int($value) ? $this->minCount = $value : parent::assignMember($name, $value),
            'predicate' => is_string($value) ? $this->predicate = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
