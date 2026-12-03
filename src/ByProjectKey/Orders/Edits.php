<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Orders;

final class Edits extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/orders/edits [operationId: get.by.projectKey.orders.edits] */
    /**
     * Query OrderEdits
     *
     * Retrieves OrderEdits in the Project.
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\GetParams\ByProjectKey\Orders\Edits $params = null): \CommercetoolsSDK\DTOs\Order\EditPagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Orders\Edits::class)->get($projectKey, $params);
    }

    /** HEAD /{projectKey}/orders/edits [operationId: head.by.projectKey.orders.edits] */
    /**
     * Check if OrderEdit exists by Query Predicate
     *
     * Checks if one or more OrderEdits exist for the provided query predicate. Returns a `200` status if any OrderEdits match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\HeadParams\ByProjectKey\Orders\Edits $params = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Orders\Edits::class)->head($projectKey, $params);
    }

    /** POST /{projectKey}/orders/edits [operationId: post.by.projectKey.orders.edits] */
    /**
     * Create OrderEdit
     *
     * Creates an OrderEdit in the Project.
     * You can either create multiple Order Edits for an Order and apply them sequentially to an Order, or create multiple Order Edits parallelly (as alternatives to each other) and apply one of them to the Order.
     *
     * You can only create an Order Edit if the [InventoryMode](ctp:api:type:InventoryMode) of the Order and its [LineItems](/projects/carts#lineitem) is `None`.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\PostParams\ByProjectKey\Orders\Edits $params): \CommercetoolsSDK\DTOs\Order\Edit
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Orders\Edits::class)->post($projectKey, $params);
    }

    /** DELETE /{projectKey}/orders/edits/{ID} [operationId: delete.by.projectKey.orders.edits.by.ID] */
    /**
     * Delete OrderEdit by ID
     *
     * Deletes an OrderEdit in the Project.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\Orders\Edits\ByID $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\Orders\Edits\ByID $params): \CommercetoolsSDK\DTOs\Order\Edit
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Orders\Edits::class)->deleteByID($identifier, $params);
    }

    /** GET /{projectKey}/orders/edits/{ID} [operationId: get.by.projectKey.orders.edits.by.ID] */
    /**
     * Get OrderEdit by ID
     *
     * Retrieves an OrderEdit with the provided `id`.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\Orders\Edits\ByID $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\Orders\Edits\ByID $params = null): \CommercetoolsSDK\DTOs\Order\Edit
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Orders\Edits::class)->getByID($identifier, $params);
    }

    /** HEAD /{projectKey}/orders/edits/{ID} [operationId: head.by.projectKey.orders.edits.by.ID] */
    /**
     * Check if OrderEdit exists by ID
     *
     * Checks if an OrderEdit exists with the provided `id`. Returns a `200` status if the OrderEdit exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\Orders\Edits\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Orders\Edits::class)->headByID($identifier);
    }

    /** POST /{projectKey}/orders/edits/{ID} [operationId: post.by.projectKey.orders.edits.by.ID] */
    /**
     * Update OrderEdit by ID
     *
     * Updates an OrderEdit in the Project using one or more [update actions](/api/projects/order-edits#update-actions).
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\Orders\Edits\ByID $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\Orders\Edits\ByID $params): \CommercetoolsSDK\DTOs\Order\Edit
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Orders\Edits::class)->postByID($identifier, $params);
    }
}
