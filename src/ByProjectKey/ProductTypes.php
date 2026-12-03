<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class ProductTypes extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/product-types [operationId: get.by.projectKey.product-types] */
    /**
     * Query ProductTypes
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\GetParams\ByProjectKey\ProductTypes $params = null): \CommercetoolsSDK\DTOs\Product\TypePagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductTypes::class)->get($projectKey, $params);
    }

    /** HEAD /{projectKey}/product-types [operationId: head.by.projectKey.product-types] */
    /**
     * Check if ProductType exists by Query Predicate
     *
     * Checks if one or more ProductTypes exist for the provided query predicate. Returns a `200` status if any ProductTypes match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\HeadParams\ByProjectKey\ProductTypes $params = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductTypes::class)->head($projectKey, $params);
    }

    /** POST /{projectKey}/product-types [operationId: post.by.projectKey.product-types] */
    /**
     * Create ProductType
     */
    public static function post(string $projectKey, \CommercetoolsSDK\PostParams\ByProjectKey\ProductTypes $params): \CommercetoolsSDK\DTOs\Product\Type
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductTypes::class)->post($projectKey, $params);
    }

    /** DELETE /{projectKey}/product-types/{ID} [operationId: delete.by.projectKey.product-types.by.ID] */
    /**
     * Delete ProductType by ID
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\ProductTypes\ByID $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\ProductTypes\ByID $params): \CommercetoolsSDK\DTOs\Product\Type
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductTypes::class)->deleteByID($identifier, $params);
    }

    /** GET /{projectKey}/product-types/{ID} [operationId: get.by.projectKey.product-types.by.ID] */
    /**
     * Get ProductType by ID
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\ProductTypes\ByID $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\ProductTypes\ByID $params = null): \CommercetoolsSDK\DTOs\Product\Type
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductTypes::class)->getByID($identifier, $params);
    }

    /** HEAD /{projectKey}/product-types/{ID} [operationId: head.by.projectKey.product-types.by.ID] */
    /**
     * Check if ProductType exists by ID
     *
     * Checks if a ProductType exists with the provided `id`. Returns a `200` status if the ProductType exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\ProductTypes\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductTypes::class)->headByID($identifier);
    }

    /** POST /{projectKey}/product-types/{ID} [operationId: post.by.projectKey.product-types.by.ID] */
    /**
     * Update ProductType by ID
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\ProductTypes\ByID $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\ProductTypes\ByID $params): \CommercetoolsSDK\DTOs\Product\Type
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductTypes::class)->postByID($identifier, $params);
    }
}
