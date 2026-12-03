<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class ShippingMethods extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/shipping-methods [operationId: get.by.projectKey.shipping-methods] */
    /**
     * Query ShippingMethods
     *
     * Retrieves all ShippingMethods in the Project.
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\GetParams\ByProjectKey\ShippingMethods $params = null): \CommercetoolsSDK\DTOs\ShippingMethod\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ShippingMethods::class)->get($projectKey, $params);
    }

    /** HEAD /{projectKey}/shipping-methods [operationId: head.by.projectKey.shipping-methods] */
    /**
     * Check if ShippingMethod exists by Query Predicate
     *
     * Checks if one or more ShippingMethods exist for the provided query predicate. Returns a `200 OK` status if any ShippingMethods match the query predicate or a [Not Found](/api/errors#404-not-found) error otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\HeadParams\ByProjectKey\ShippingMethods $params = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ShippingMethods::class)->head($projectKey, $params);
    }

    /** POST /{projectKey}/shipping-methods [operationId: post.by.projectKey.shipping-methods] */
    /**
     * Create ShippingMethod
     *
     * Creates a ShippingMethod in the Project.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\PostParams\ByProjectKey\ShippingMethods $params): \CommercetoolsSDK\DTOs\ShippingMethod
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ShippingMethods::class)->post($projectKey, $params);
    }

    /** DELETE /{projectKey}/shipping-methods/{ID} [operationId: delete.by.projectKey.shipping-methods.by.ID] */
    /**
     * Delete ShippingMethod by ID
     *
     * Deletes a ShippingMethod in the Project.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\ShippingMethods\ByID $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\ShippingMethods\ByID $params): \CommercetoolsSDK\DTOs\ShippingMethod
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ShippingMethods::class)->deleteByID($identifier, $params);
    }

    /** GET /{projectKey}/shipping-methods/{ID} [operationId: get.by.projectKey.shipping-methods.by.ID] */
    /**
     * Get ShippingMethod by ID
     *
     * Retrieves a ShippingMethod with the provided `id`.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\ShippingMethods\ByID $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\ShippingMethods\ByID $params = null): \CommercetoolsSDK\DTOs\ShippingMethod
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ShippingMethods::class)->getByID($identifier, $params);
    }

    /** HEAD /{projectKey}/shipping-methods/{ID} [operationId: head.by.projectKey.shipping-methods.by.ID] */
    /**
     * Check if ShippingMethod exists by ID
     *
     * Checks if a ShippingMethod exists with the provided `id`. Returns a `200 OK` status if the ShippingMethod exists or a [Not Found](/api/errors#404-not-found) error otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\ShippingMethods\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ShippingMethods::class)->headByID($identifier);
    }

    /** POST /{projectKey}/shipping-methods/{ID} [operationId: post.by.projectKey.shipping-methods.by.ID] */
    /**
     * Update ShippingMethod by ID
     *
     * Updates a ShippingMethod in the Project using one or more [update actions](/api/projects/shippingMethods#update-actions).
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\ShippingMethods\ByID $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\ShippingMethods\ByID $params): \CommercetoolsSDK\DTOs\ShippingMethod
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ShippingMethods::class)->postByID($identifier, $params);
    }
}
