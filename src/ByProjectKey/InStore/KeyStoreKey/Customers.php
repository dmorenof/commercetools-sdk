<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey;

final class Customers extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/in-store/key={storeKey}/customers [operationId: get.by.projectKey.in-store.key={storeKey}.customers] */
    /**
     * Query Customers in Store
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Customers $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\InStore\KeyStoreKey\Customers $params = null): \CommercetoolsSDK\DTOs\Customer\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Customers::class)->get($identifier, $params);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/customers [operationId: head.by.projectKey.in-store.key={storeKey}.customers] */
    /**
     * Check if Customers exist in Store by Query Predicate
     *
     * Checks if one or more Customers exist for the provided query predicate. Returns a `200` status if any Customers match the query predicate, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Customers $identifier, ?\CommercetoolsSDK\HeadParams\ByProjectKey\InStore\KeyStoreKey\Customers $params = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Customers::class)->head($identifier, $params);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/customers [operationId: post.by.projectKey.in-store.key={storeKey}.customers] */
    /**
     * Create (sign up) Customer in Store
     *
     * When using this endpoint, if omitted, the Customer `stores` field is set to the [Store](ctp:api:type:Store) specified in the path parameter.
     *
     * If a Cart with a `store` field specified, the `store` field must reference the same [Store](ctp:api:type:Store) specified in the `{storeKey}` path parameter.
     *
     * Allows converting an anonymous Cart to the active Cart of a Customer with [cart merge](/api/customers-apis-overview#cart-merge-during-sign-in-and-sign-up).
     * If the Customer has multiple active Carts, the anonymous Cart is merged into the most recently modified active Cart.
     *
     * Creating a Customer produces the [CustomerCreated](ctp:api:type:CustomerCreatedMessage) Message. Simultaneously creating two Customers with the same email address can return a [LockedField](ctp:api:type:LockedFieldError) error.
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Customers $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\InStore\KeyStoreKey\Customers $params): \CommercetoolsSDK\DTOs\Customer\SignInResult
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Customers::class)->post($identifier, $params);
    }

    /** DELETE /{projectKey}/in-store/key={storeKey}/customers/{ID} [operationId: delete.by.projectKey.in-store.key={storeKey}.customers.by.ID] */
    /**
     * Delete Customer in Store by ID
     *
     * Deleting a Customer produces the [CustomerDeleted](ctp:api:type:CustomerDeletedMessage) Message.
     *
     * If the Customer exists in the Project but the `stores` field references a different Store, this method returns a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Customers\ByID $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\InStore\KeyStoreKey\Customers\ByID $params): \CommercetoolsSDK\DTOs\Customer
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Customers::class)->deleteByID($identifier, $params);
    }

    /** GET /{projectKey}/in-store/key={storeKey}/customers/{ID} [operationId: get.by.projectKey.in-store.key={storeKey}.customers.by.ID] */
    /**
     * Get Customer in Store by ID
     *
     * If the Customer exists in the Project but the `stores` field references a different Store, this method returns a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Customers\ByID $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\InStore\KeyStoreKey\Customers\ByID $params = null): \CommercetoolsSDK\DTOs\Customer
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Customers::class)->getByID($identifier, $params);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/customers/{ID} [operationId: head.by.projectKey.in-store.key={storeKey}.customers.by.ID] */
    /**
     * Check if Customer exists in Store by ID
     *
     * Checks if a Customer exists with the provided `id`. Returns a `200` status if the Customer exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Customers\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Customers::class)->headByID($identifier);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/customers/{ID} [operationId: post.by.projectKey.in-store.key={storeKey}.customers.by.ID] */
    /**
     * Update Customer in Store by ID
     *
     * If the Customer exists in the Project but the `stores` field references a different [Store](ctp:api:type:Store), this method returns a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error.
     *
     * Simultaneously updating two Customers with the same email address can return a [LockedField](ctp:api:type:LockedFieldError) error.
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Customers\ByID $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\InStore\KeyStoreKey\Customers\ByID $params): \CommercetoolsSDK\DTOs\Customer
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Customers::class)->postByID($identifier, $params);
    }
}
