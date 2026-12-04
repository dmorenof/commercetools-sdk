<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Facet;

final class Range extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'count',
        'from',
        'fromStr',
        'max',
        'mean',
        'min',
        'to',
        'toStr',
        'total',
    ];

    /**
     * Number of [ProductVariants](ctp:api:type:ProductVariant) for which the values in a field fall into the specified range.
     * Format: int64
     */
    public int $count;
    /**
     * The range's lower endpoint.
     *
     * `0` represents -∞.
     */
    public float $from;
    /**
     * The range's lower endpoint.
     *
     * An empty string represents -∞.
     */
    public string $fromStr;
    /**
     * Maximum value within the range.
     */
    public float $max;
    /**
     * Arithmetic mean of the values within the range.
     */
    public float $mean;
    /**
     * Minimum value within the range.
     */
    public float $min;
    /**
     * Number of [Products](ctp:api:type:Product) for which the values in a field fall into the specified range.
     *
     * Present only if the `counting products` [extension](/projects/product-projection-search#counting-products) is enabled.
     * Format: int64
     */
    public int $productCount;
    /**
     * The range's upper endpoint.
     *
     * `0` represents +∞.
     */
    public float $to;
    /**
     * The range's upper endpoint.
     *
     * An empty string represents +∞.
     */
    public string $toStr;
    /**
     * Sum of all values contained in the range.
     */
    public float $total;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'count' => is_int($value) ? $this->count = $value : parent::assignMember($name, $value),
            'from' => is_float($value) ? $this->from = $value : parent::assignMember($name, $value),
            'fromStr' => is_string($value) ? $this->fromStr = $value : parent::assignMember($name, $value),
            'max' => is_float($value) ? $this->max = $value : parent::assignMember($name, $value),
            'mean' => is_float($value) ? $this->mean = $value : parent::assignMember($name, $value),
            'min' => is_float($value) ? $this->min = $value : parent::assignMember($name, $value),
            'productCount' => is_int($value) ? $this->productCount = $value : parent::assignMember($name, $value),
            'to' => is_float($value) ? $this->to = $value : parent::assignMember($name, $value),
            'toStr' => is_string($value) ? $this->toStr = $value : parent::assignMember($name, $value),
            'total' => is_float($value) ? $this->total = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
