<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class ProductSelections extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/product-selections [operationId: get.by.projectKey.product-selections] */
    /**
     * Query ProductSelections
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\GetParams\ByProjectKey\ProductSelections $params = null): \CommercetoolsSDK\DTOs\Product\SelectionPagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductSelections::class)->get($projectKey, $params);
    }

    /** HEAD /{projectKey}/product-selections [operationId: head.by.projectKey.product-selections] */
    /**
     * Check if ProductSelection exists by Query Predicate
     *
     * Checks if one or more ProductSelections exist for the provided query predicate. Returns a `200` status if any ProductSelections match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\HeadParams\ByProjectKey\ProductSelections $params = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductSelections::class)->head($projectKey, $params);
    }

    /** POST /{projectKey}/product-selections [operationId: post.by.projectKey.product-selections] */
    /**
     * Create ProductSelection
     */
    public static function post(string $projectKey, \CommercetoolsSDK\PostParams\ByProjectKey\ProductSelections $params): \CommercetoolsSDK\DTOs\Product\Selection
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductSelections::class)->post($projectKey, $params);
    }

    /** DELETE /{projectKey}/product-selections/{ID} [operationId: delete.by.projectKey.product-selections.by.ID] */
    /**
     * Delete ProductSelection by ID
     *
     * Deletion will only succeed if the Product Selection is not assigned to any [Store](ctp:api:type:Store).
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\ProductSelections\ByID $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\ProductSelections\ByID $params): \CommercetoolsSDK\DTOs\Product\Selection
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductSelections::class)->deleteByID($identifier, $params);
    }

    /** GET /{projectKey}/product-selections/{ID} [operationId: get.by.projectKey.product-selections.by.ID] */
    /**
     * Get ProductSelection by ID
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\ProductSelections\ByID $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\ProductSelections\ByID $params = null): \CommercetoolsSDK\DTOs\Product\Selection
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductSelections::class)->getByID($identifier, $params);
    }

    /** HEAD /{projectKey}/product-selections/{ID} [operationId: head.by.projectKey.product-selections.by.ID] */
    /**
     * Check if ProductSelection exists by ID
     *
     * Checks if a ProductSelection exists with the provided `id`. Returns a `200` status if the ProductSelection exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\ProductSelections\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductSelections::class)->headByID($identifier);
    }

    /** POST /{projectKey}/product-selections/{ID} [operationId: post.by.projectKey.product-selections.by.ID] */
    /**
     * Update ProductSelection by ID
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\ProductSelections\ByID $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\ProductSelections\ByID $params): \CommercetoolsSDK\DTOs\Product\Selection
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductSelections::class)->postByID($identifier, $params);
    }
}
