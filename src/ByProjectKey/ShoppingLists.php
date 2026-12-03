<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class ShoppingLists extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/shopping-lists [operationId: get.by.projectKey.shopping-lists] */
    /**
     * Query ShoppingLists
     *
     * Retrieves ShoppingLists in the Project.
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\GetParams\ByProjectKey\ShoppingLists $params = null): \CommercetoolsSDK\DTOs\ShoppingList\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ShoppingLists::class)->get($projectKey, $params);
    }

    /** HEAD /{projectKey}/shopping-lists [operationId: head.by.projectKey.shopping-lists] */
    /**
     * Check if ShoppingList exists by Query Predicate
     *
     * Checks if one or more ShoppingLists exist for the provided query predicate. Returns a `200` status if any ShoppingLists match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\HeadParams\ByProjectKey\ShoppingLists $params = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ShoppingLists::class)->head($projectKey, $params);
    }

    /** POST /{projectKey}/shopping-lists [operationId: post.by.projectKey.shopping-lists] */
    /**
     * Create ShoppingList
     *
     * Create a ShoppingList in the Project.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\PostParams\ByProjectKey\ShoppingLists $params): \CommercetoolsSDK\DTOs\ShoppingList
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ShoppingLists::class)->post($projectKey, $params);
    }

    /** DELETE /{projectKey}/shopping-lists/{ID} [operationId: delete.by.projectKey.shopping-lists.by.ID] */
    /**
     * Delete ShoppingList by ID
     *
     * Deletes a ShoppingList in the Project.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\ShoppingLists\ByID $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\ShoppingLists\ByID $params): \CommercetoolsSDK\DTOs\ShoppingList
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ShoppingLists::class)->deleteByID($identifier, $params);
    }

    /** GET /{projectKey}/shopping-lists/{ID} [operationId: get.by.projectKey.shopping-lists.by.ID] */
    /**
     * Get ShoppingList by ID
     *
     * Retrieves a ShoppingList with the provided `id`.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\ShoppingLists\ByID $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\ShoppingLists\ByID $params = null): \CommercetoolsSDK\DTOs\ShoppingList
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ShoppingLists::class)->getByID($identifier, $params);
    }

    /** HEAD /{projectKey}/shopping-lists/{ID} [operationId: head.by.projectKey.shopping-lists.by.ID] */
    /**
     * Check if ShoppingList exists by ID
     *
     * Checks if a ShoppingList exists with the provided `id`. Returns a `200` status if the ShoppingList exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\ShoppingLists\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ShoppingLists::class)->headByID($identifier);
    }

    /** POST /{projectKey}/shopping-lists/{ID} [operationId: post.by.projectKey.shopping-lists.by.ID] */
    /**
     * Update ShoppingList by ID
     *
     * Updates a ShoppingList in the Project using one or more [update actions](/api/projects/shoppingLists#update-actions).
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\ShoppingLists\ByID $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\ShoppingLists\ByID $params): \CommercetoolsSDK\DTOs\ShoppingList
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ShoppingLists::class)->postByID($identifier, $params);
    }
}
