<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey;

final class QuoteRequests extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/in-store/key={storeKey}/quote-requests [operationId: get.by.projectKey.in-store.key={storeKey}.quote-requests] */
    /**
     * Query QuoteRequests in Store
     *
     * Retrieves QuoteRequests in a [Store](ctp:api:type:Store).
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\QuoteRequests $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\InStore\KeyStoreKey\QuoteRequests $params = null): \CommercetoolsSDK\DTOs\Quote\RequestPagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\QuoteRequests::class)->get($identifier, $params);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/quote-requests [operationId: head.by.projectKey.in-store.key={storeKey}.quote-requests] */
    /**
     * Check if QuoteRequest exists in Store by Query Predicate
     *
     * Checks if one or more QuoteRequests exist for the provided query predicate in a [Store](ctp:api:type:Store). Returns a `200` status if any QuoteRequests match the query predicate, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\QuoteRequests $identifier, ?\CommercetoolsSDK\HeadParams\ByProjectKey\InStore\KeyStoreKey\QuoteRequests $params = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\QuoteRequests::class)->head($identifier, $params);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/quote-requests [operationId: post.by.projectKey.in-store.key={storeKey}.quote-requests] */
    /**
     * Create QuoteRequest in Store
     *
     * Creates a QuoteRequest in a [Store](ctp:api:type:Store).
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\QuoteRequests $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\InStore\KeyStoreKey\QuoteRequests $params): \CommercetoolsSDK\DTOs\Quote\Request
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\QuoteRequests::class)->post($identifier, $params);
    }

    /** DELETE /{projectKey}/in-store/key={storeKey}/quote-requests/{ID} [operationId: delete.by.projectKey.in-store.key={storeKey}.quote-requests.by.ID] */
    /**
     * Delete QuoteRequest in Store by ID
     *
     * Deletes a QuoteRequest in a [Store](ctp:api:type:Store).
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\QuoteRequests\ByID $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\InStore\KeyStoreKey\QuoteRequests\ByID $params): \CommercetoolsSDK\DTOs\Quote\Request
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\QuoteRequests::class)->deleteByID($identifier, $params);
    }

    /** GET /{projectKey}/in-store/key={storeKey}/quote-requests/{ID} [operationId: get.by.projectKey.in-store.key={storeKey}.quote-requests.by.ID] */
    /**
     * Get QuoteRequest in Store by ID
     *
     * Retrieves a QuoteRequest with the provided `id` in a [Store](ctp:api:type:Store).
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\QuoteRequests\ByID $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\InStore\KeyStoreKey\QuoteRequests\ByID $params = null): \CommercetoolsSDK\DTOs\Quote\Request
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\QuoteRequests::class)->getByID($identifier, $params);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/quote-requests/{ID} [operationId: head.by.projectKey.in-store.key={storeKey}.quote-requests.by.ID] */
    /**
     * Check if QuoteRequest exists in Store by ID
     *
     * Checks if a QuoteRequest exists with the provided `id` in a [Store](ctp:api:type:Store). Returns a `200` status if the QuoteRequest exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\QuoteRequests\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\QuoteRequests::class)->headByID($identifier);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/quote-requests/{ID} [operationId: post.by.projectKey.in-store.key={storeKey}.quote-requests.by.ID] */
    /**
     * Update QuoteRequest in Store by ID
     *
     * Updates a QuoteRequest in a [Store](ctp:api:type:Store).
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\QuoteRequests\ByID $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\InStore\KeyStoreKey\QuoteRequests\ByID $params): \CommercetoolsSDK\DTOs\Quote\Request
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\QuoteRequests::class)->postByID($identifier, $params);
    }
}
