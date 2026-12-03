<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey;

final class ShoppingLists extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/in-store/key={storeKey}/shopping-lists [operationId: get.by.projectKey.in-store.key={storeKey}.shopping-lists] */
    /**
     * Query ShoppingLists in Store
     *
     * Retrieves ShoppingLists in a [Store](ctp:api:type:Store).
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\ShoppingLists $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\InStore\KeyStoreKey\ShoppingLists $params = null): \CommercetoolsSDK\DTOs\ShoppingList\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\ShoppingLists::class)->get($identifier, $params);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/shopping-lists [operationId: head.by.projectKey.in-store.key={storeKey}.shopping-lists] */
    /**
     * Check if ShoppingList exists in Store by Query Predicate
     *
     * Checks if one or more ShoppingLists exist for the provided query predicate in a [Store](ctp:api:type:Store). Returns a `200` status if any ShoppingLists match the query predicate or, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\ShoppingLists $identifier, ?\CommercetoolsSDK\HeadParams\ByProjectKey\InStore\KeyStoreKey\ShoppingLists $params = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\ShoppingLists::class)->head($identifier, $params);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/shopping-lists [operationId: post.by.projectKey.in-store.key={storeKey}.shopping-lists] */
    /**
     * Create ShoppingList in Store
     *
     * Creates a ShoppingList in a [Store](ctp:api:type:Store).
     * When using this endpoint, the `store` field of a ShoppingList is always set to the [Store](ctp:api:type:Store) specified in the path parameter.
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\ShoppingLists $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\InStore\KeyStoreKey\ShoppingLists $params): \CommercetoolsSDK\DTOs\ShoppingList
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\ShoppingLists::class)->post($identifier, $params);
    }

    /** DELETE /{projectKey}/in-store/key={storeKey}/shopping-lists/{ID} [operationId: delete.by.projectKey.in-store.key={storeKey}.shopping-lists.by.ID] */
    /**
     * Delete ShoppingList in Store by ID
     *
     * Deletes a ShoppingList in a [Store](ctp:api:type:Store).
     * If a ShoppingList exists in a Project but does _not_ have the `store` field, or the `store` field references a different Store,
     * the [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\ShoppingLists\ByID $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\InStore\KeyStoreKey\ShoppingLists\ByID $params): \CommercetoolsSDK\DTOs\ShoppingList
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\ShoppingLists::class)->deleteByID($identifier, $params);
    }

    /** GET /{projectKey}/in-store/key={storeKey}/shopping-lists/{ID} [operationId: get.by.projectKey.in-store.key={storeKey}.shopping-lists.by.ID] */
    /**
     * Get ShoppingList in Store by ID
     *
     * Retrieves a ShoppingList with the provided `id` in a [Store](ctp:api:type:Store).
     * If a ShoppingList exists in a Project but does _not_ have the `store` field, or the `store` field references a different Store,
     * the [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\ShoppingLists\ByID $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\InStore\KeyStoreKey\ShoppingLists\ByID $params = null): \CommercetoolsSDK\DTOs\ShoppingList
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\ShoppingLists::class)->getByID($identifier, $params);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/shopping-lists/{ID} [operationId: head.by.projectKey.in-store.key={storeKey}.shopping-lists.by.ID] */
    /**
     * Check if ShoppingList exists in Store by ID
     *
     * Checks if a ShoppingList exists with the provided `id` in a [Store](ctp:api:type:Store). Returns a `200` status if the ShoppingList exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\ShoppingLists\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\ShoppingLists::class)->headByID($identifier);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/shopping-lists/{ID} [operationId: post.by.projectKey.in-store.key={storeKey}.shopping-lists.by.ID] */
    /**
     * Update ShoppingList in Store by ID
     *
     * Updates a ShoppingList in a [Store](ctp:api:type:Store) using one or more [update actions](/api/projects/shoppingLists#update-actions).
     * If a ShoppingList exists in a Project but does _not_ have the `store` field, or the `store` field references a different Store,
     * the [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned.
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\ShoppingLists\ByID $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\InStore\KeyStoreKey\ShoppingLists\ByID $params): \CommercetoolsSDK\DTOs\ShoppingList
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\ShoppingLists::class)->postByID($identifier, $params);
    }
}
