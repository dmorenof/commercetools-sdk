<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class Products extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/products [operationId: get.by.projectKey.products] */
    /**
     * Query Products
     *
     * If [Product price selection query parameters](/api/projects/productProjections#product-price-selection) are provided, the selected Prices are added to the response.
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\GetParams\ByProjectKey\Products $params = null): \CommercetoolsSDK\DTOs\Product\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Products::class)->get($projectKey, $params);
    }

    /** HEAD /{projectKey}/products [operationId: head.by.projectKey.products] */
    /**
     * Check if Product exists by Query Predicate
     *
     * Checks if one or more Products exist for the provided query predicate. Returns a `200` status if any Products match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\HeadParams\ByProjectKey\Products $params = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Products::class)->head($projectKey, $params);
    }

    /** POST /{projectKey}/products [operationId: post.by.projectKey.products] */
    /**
     * Create Product
     *
     * To create a new Product, send a representation that is going to become the initial _staged_ and _current_ representation of the new Product in the catalog.
     * If [Product price selection query parameters](/api/projects/productProjections#product-price-selection) are provided, selected Prices will be added to the response.
     * Produces the [ProductCreated](/projects/messages/product-catalog-messages#product-created) Message.
     *
     * A failed response can return an [OverlappingPriceValidity](ctp:api:type:OverlappingPriceValidityError) error.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\PostParams\ByProjectKey\Products $params): \CommercetoolsSDK\DTOs\Product
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Products::class)->post($projectKey, $params);
    }

    /** DELETE /{projectKey}/products/{ID} [operationId: delete.by.projectKey.products.by.ID] */
    /**
     * Delete Product by ID
     *
     * If [Product price selection query parameters](/api/projects/productProjections#product-price-selection) are provided, the selected Prices are added to the response.
     * Produces the [ProductDeleted](/projects/messages/product-catalog-messages#product-deleted) Message.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\Products\ByID $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\Products\ByID $params): \CommercetoolsSDK\DTOs\Product
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Products::class)->deleteByID($identifier, $params);
    }

    /** GET /{projectKey}/products/{ID} [operationId: get.by.projectKey.products.by.ID] */
    /**
     * Get Product by ID
     *
     * If [Product price selection query parameters](/api/projects/productProjections#product-price-selection) are provided, the selected Prices are added to the response.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\Products\ByID $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\Products\ByID $params = null): \CommercetoolsSDK\DTOs\Product
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Products::class)->getByID($identifier, $params);
    }

    /** HEAD /{projectKey}/products/{ID} [operationId: head.by.projectKey.products.by.ID] */
    /**
     * Check if Product exists by ID
     *
     * Checks if a Product exists with the provided `id`. Returns a `200` status if the Product exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\Products\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Products::class)->headByID($identifier);
    }

    /** POST /{projectKey}/products/{ID} [operationId: post.by.projectKey.products.by.ID] */
    /**
     * Update Product by ID
     *
     * If [Product price selection query parameters](/api/projects/productProjections#product-price-selection) are provided, the selected Prices are added to the response.
     *
     * A failed response can return a [DuplicatePriceScope](ctp:api:type:DuplicatePriceScopeError), [OverlappingPriceValidity](ctp:api:type:OverlappingPriceValidityError), [DuplicateVariantValues](ctp:api:type:DuplicateVariantValuesError), [DuplicateAttributeValue](ctp:api:type:DuplicateAttributeValueError), or [DuplicateAttributeValues](ctp:api:type:DuplicateAttributeValuesError) error.
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\Products\ByID $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\Products\ByID $params): \CommercetoolsSDK\DTOs\Product
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Products::class)->postByID($identifier, $params);
    }
}
