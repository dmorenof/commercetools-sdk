<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Customers;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/customers/key={key} [operationId: delete.by.projectKey.customers.key={key}] */
    /**
     * Delete Customer by Key
     *
     * Deleting a Customer produces the [CustomerDeleted](ctp:api:type:CustomerDeletedMessage) Message.
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\Customers\KeyKey $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\Customers\KeyKey $params): \CommercetoolsSDK\DTOs\Customer
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Customers\KeyKey::class)->delete($identifier, $params);
    }

    /** GET /{projectKey}/customers/key={key} [operationId: get.by.projectKey.customers.key={key}] */
    /**
     * Get Customer by Key
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\Customers\KeyKey $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\Customers\KeyKey $params = null): \CommercetoolsSDK\DTOs\Customer
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Customers\KeyKey::class)->get($identifier, $params);
    }

    /** HEAD /{projectKey}/customers/key={key} [operationId: head.by.projectKey.customers.key={key}] */
    /**
     * Check if Customer exists by Key
     *
     * Checks if a Customer exists with the provided `key`. Returns a `200` status if the Customer exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\Customers\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Customers\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/customers/key={key} [operationId: post.by.projectKey.customers.key={key}] */
    /**
     * Update Customer by Key
     *
     * Simultaneously updating two Customers with the same email address can return a [LockedField](ctp:api:type:LockedFieldError) error.
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\Customers\KeyKey $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\Customers\KeyKey $params): \CommercetoolsSDK\DTOs\Customer
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Customers\KeyKey::class)->post($identifier, $params);
    }
}
