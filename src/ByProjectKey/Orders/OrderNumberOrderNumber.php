<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Orders;

final class OrderNumberOrderNumber extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/orders/order-number={orderNumber} [operationId: delete.by.projectKey.orders.order-number={orderNumber}] */
    /**
     * Delete Order by OrderNumber
     *
     * Deletes an Order in the Project.
     * Deleting an Order produces the [OrderDeleted](ctp:api:type:OrderDeletedMessage) Message.
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\Orders\OrderNumberOrderNumber $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\Orders\OrderNumberOrderNumber $params): \CommercetoolsSDK\DTOs\Order
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Orders\OrderNumberOrderNumber::class)->delete($identifier, $params);
    }

    /** GET /{projectKey}/orders/order-number={orderNumber} [operationId: get.by.projectKey.orders.order-number={orderNumber}] */
    /**
     * Get Order by OrderNumber
     *
     * Retrieves an Order with the provided `orderNumber`.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\Orders\OrderNumberOrderNumber $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\Orders\OrderNumberOrderNumber $params = null): \CommercetoolsSDK\DTOs\Order
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Orders\OrderNumberOrderNumber::class)->get($identifier, $params);
    }

    /** HEAD /{projectKey}/orders/order-number={orderNumber} [operationId: head.by.projectKey.orders.order-number={orderNumber}] */
    /**
     * Check if Order exists by OrderNumber
     *
     * Checks if an Order exists with the provided `orderNumber`. Returns a `200` status if the Order exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\Orders\OrderNumberOrderNumber $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Orders\OrderNumberOrderNumber::class)->head($identifier);
    }

    /** POST /{projectKey}/orders/order-number={orderNumber} [operationId: post.by.projectKey.orders.order-number={orderNumber}] */
    /**
     * Update Order by OrderNumber
     *
     * Updates an Order in the Project using one or more [update actions](/api/projects/orders#update-actions).
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\Orders\OrderNumberOrderNumber $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\Orders\OrderNumberOrderNumber $params): \CommercetoolsSDK\DTOs\Order
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Orders\OrderNumberOrderNumber::class)->post($identifier, $params);
    }
}
