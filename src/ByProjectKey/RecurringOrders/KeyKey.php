<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\RecurringOrders;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/recurring-orders/key={key} [operationId: delete.by.projectKey.recurring-orders.key={key}] */
    /**
     * Delete RecurringOrder by Key
     *
     * Deletes a Recurring Order in the Project.
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\RecurringOrders\KeyKey $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\RecurringOrders\KeyKey $params): \CommercetoolsSDK\DTOs\RecurringOrder
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\RecurringOrders\KeyKey::class)->delete($identifier, $params);
    }

    /** GET /{projectKey}/recurring-orders/key={key} [operationId: get.by.projectKey.recurring-orders.key={key}] */
    /**
     * Get RecurringOrder by Key
     *
     * Retrieves a Recurring Order with the provided `key`.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\RecurringOrders\KeyKey $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\RecurringOrders\KeyKey $params = null): \CommercetoolsSDK\DTOs\RecurringOrder
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\RecurringOrders\KeyKey::class)->get($identifier, $params);
    }

    /** HEAD /{projectKey}/recurring-orders/key={key} [operationId: head.by.projectKey.recurring-orders.key={key}] */
    /**
     * Check if RecurringOrder exists by Key
     *
     * Checks if a Recurring Order exists with the provided `key`. Returns a `200` status if the Recurring Order exists, or a [NotFound](ctp:api:type:ResourceNotFoundError) error otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\RecurringOrders\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\RecurringOrders\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/recurring-orders/key={key} [operationId: post.by.projectKey.recurring-orders.key={key}] */
    /**
     * Update RecurringOrder by Key
     *
     * Updates a Recurring Order using one or more [update actions](/api/projects/recurring-orders#update-actions).
     *
     * A Recurring Order can only be updated when it is not processing an Order. Otherwise, an [InvalidOperation](ctp:api:type:InvalidOperationError) error is returned.
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\RecurringOrders\KeyKey $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\RecurringOrders\KeyKey $params): \CommercetoolsSDK\DTOs\RecurringOrder
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\RecurringOrders\KeyKey::class)->post($identifier, $params);
    }
}
