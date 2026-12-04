<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Search;

/**
 * Controls indexing of resources to be provided on high performance read-only search endpoints.
 */
final class IndexingConfiguration extends \SDKGenerator\Runtime\DTO
{
    public \CommercetoolsSDK\DTOs\Search\IndexingConfigurationValues $businessUnits;
    public \CommercetoolsSDK\DTOs\Search\IndexingConfigurationValues $customers;
    public \CommercetoolsSDK\DTOs\Search\IndexingConfigurationValues $orders;
    public \CommercetoolsSDK\DTOs\Search\IndexingConfigurationValues $products;
    public \CommercetoolsSDK\DTOs\Search\IndexingConfigurationValues $productsSearch;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'businessUnits' => $value instanceof \stdClass ? $this->businessUnits = new \CommercetoolsSDK\DTOs\Search\IndexingConfigurationValues($value) : parent::assignMember($name, $value),
            'customers' => $value instanceof \stdClass ? $this->customers = new \CommercetoolsSDK\DTOs\Search\IndexingConfigurationValues($value) : parent::assignMember($name, $value),
            'orders' => $value instanceof \stdClass ? $this->orders = new \CommercetoolsSDK\DTOs\Search\IndexingConfigurationValues($value) : parent::assignMember($name, $value),
            'products' => $value instanceof \stdClass ? $this->products = new \CommercetoolsSDK\DTOs\Search\IndexingConfigurationValues($value) : parent::assignMember($name, $value),
            'productsSearch' => $value instanceof \stdClass ? $this->productsSearch = new \CommercetoolsSDK\DTOs\Search\IndexingConfigurationValues($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
