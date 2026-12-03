<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class Customers extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/customers [operationId: get.by.projectKey.customers] */
    /**
     * Query Customers
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\GetParams\ByProjectKey\Customers $params = null): \CommercetoolsSDK\DTOs\Customer\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Customers::class)->get($projectKey, $params);
    }

    /** HEAD /{projectKey}/customers [operationId: head.by.projectKey.customers] */
    /**
     * Check if Customer exists by Query Predicate
     *
     * Checks if one or more Customers exist for the provided query predicate. Returns a `200` status if any Customers match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\HeadParams\ByProjectKey\Customers $params = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Customers::class)->head($projectKey, $params);
    }

    /** POST /{projectKey}/customers [operationId: post.by.projectKey.customers] */
    /**
     * Create (sign up) Customer
     *
     * Allows converting an anonymous Cart to the active Cart of a Customer with [cart merge](/api/customers-apis-overview#cart-merge-during-sign-in-and-sign-up).
     *
     * Creating a Customer produces the [CustomerCreated](ctp:api:type:CustomerCreatedMessage) Message. Simultaneously creating two Customers with the same email address can return a [LockedField](ctp:api:type:LockedFieldError) error.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\PostParams\ByProjectKey\Customers $params): \CommercetoolsSDK\DTOs\Customer\SignInResult
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Customers::class)->post($projectKey, $params);
    }

    /** DELETE /{projectKey}/customers/{ID} [operationId: delete.by.projectKey.customers.by.ID] */
    /**
     * Delete Customer by ID
     *
     * Deleting a Customer produces the [CustomerDeleted](ctp:api:type:CustomerDeletedMessage) Message.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\Customers\ByID $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\Customers\ByID $params): \CommercetoolsSDK\DTOs\Customer
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Customers::class)->deleteByID($identifier, $params);
    }

    /** GET /{projectKey}/customers/{ID} [operationId: get.by.projectKey.customers.by.ID] */
    /**
     * Get Customer by ID
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\Customers\ByID $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\Customers\ByID $params = null): \CommercetoolsSDK\DTOs\Customer
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Customers::class)->getByID($identifier, $params);
    }

    /** HEAD /{projectKey}/customers/{ID} [operationId: head.by.projectKey.customers.by.ID] */
    /**
     * Check if Customer exists by ID
     *
     * Checks if a Customer exists with the provided `id`. Returns a `200` status if the Customer exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\Customers\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Customers::class)->headByID($identifier);
    }

    /** POST /{projectKey}/customers/{ID} [operationId: post.by.projectKey.customers.by.ID] */
    /**
     * Update Customer by ID
     *
     * Simultaneously updating two Customers with the same email address can return a [LockedField](ctp:api:type:LockedFieldError) error.
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\Customers\ByID $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\Customers\ByID $params): \CommercetoolsSDK\DTOs\Customer
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Customers::class)->postByID($identifier, $params);
    }
}
