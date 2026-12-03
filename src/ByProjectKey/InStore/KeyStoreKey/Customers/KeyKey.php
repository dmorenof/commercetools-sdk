<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey\Customers;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/in-store/key={storeKey}/customers/key={key} [operationId: delete.by.projectKey.in-store.key={storeKey}.customers.key={key}] */
    /**
     * Delete Customer in Store by Key
     *
     * Deleting a Customer produces the [CustomerDeleted](ctp:api:type:CustomerDeletedMessage) Message.
     *
     * If the Customer exists in the Project but the `stores` field references a different [Store](ctp:api:type:Store), this method returns a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error.
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Customers\KeyKey $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\InStore\KeyStoreKey\Customers\KeyKey $params): \CommercetoolsSDK\DTOs\Customer
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Customers\KeyKey::class)->delete($identifier, $params);
    }

    /** GET /{projectKey}/in-store/key={storeKey}/customers/key={key} [operationId: get.by.projectKey.in-store.key={storeKey}.customers.key={key}] */
    /**
     * Get Customer in Store by Key
     *
     * If the Customer exists in the Project but the `stores` field references a different [Store](ctp:api:type:Store), this method returns a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Customers\KeyKey $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\InStore\KeyStoreKey\Customers\KeyKey $params = null): \CommercetoolsSDK\DTOs\Customer
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Customers\KeyKey::class)->get($identifier, $params);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/customers/key={key} [operationId: head.by.projectKey.in-store.key={storeKey}.customers.key={key}] */
    /**
     * Check if Customer exists in Store by Key
     *
     * Checks if a Customer exists with the provided `key`. Returns a `200` status if the Customer exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Customers\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Customers\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/customers/key={key} [operationId: post.by.projectKey.in-store.key={storeKey}.customers.key={key}] */
    /**
     * Update Customer in Store by Key
     *
     * If the Customer exists in the Project but the `stores` field references a different Store, this method returns a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error.
     *
     * Simultaneously updating two Customers with the same email address can return a [LockedField](ctp:api:type:LockedFieldError) error.
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Customers\KeyKey $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\InStore\KeyStoreKey\Customers\KeyKey $params): \CommercetoolsSDK\DTOs\Customer
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Customers\KeyKey::class)->post($identifier, $params);
    }
}
