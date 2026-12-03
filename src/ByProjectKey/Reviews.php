<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class Reviews extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/reviews [operationId: get.by.projectKey.reviews] */
    /**
     * Query Reviews
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\GetParams\ByProjectKey\Reviews $params = null): \CommercetoolsSDK\DTOs\Review\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Reviews::class)->get($projectKey, $params);
    }

    /** HEAD /{projectKey}/reviews [operationId: head.by.projectKey.reviews] */
    /**
     * Check if Review exists by Query Predicate
     *
     * Checks if one or more Reviews exist for the provided query predicate. Returns a `200` status if any Reviews match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\HeadParams\ByProjectKey\Reviews $params = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Reviews::class)->head($projectKey, $params);
    }

    /** POST /{projectKey}/reviews [operationId: post.by.projectKey.reviews] */
    /**
     * Create Review
     */
    public static function post(string $projectKey, \CommercetoolsSDK\PostParams\ByProjectKey\Reviews $params): \CommercetoolsSDK\DTOs\Review
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Reviews::class)->post($projectKey, $params);
    }

    /** DELETE /{projectKey}/reviews/{ID} [operationId: delete.by.projectKey.reviews.by.ID] */
    /**
     * Delete Review by ID
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\Reviews\ByID $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\Reviews\ByID $params): \CommercetoolsSDK\DTOs\Review
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Reviews::class)->deleteByID($identifier, $params);
    }

    /** GET /{projectKey}/reviews/{ID} [operationId: get.by.projectKey.reviews.by.ID] */
    /**
     * Get Review by ID
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\Reviews\ByID $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\Reviews\ByID $params = null): \CommercetoolsSDK\DTOs\Review
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Reviews::class)->getByID($identifier, $params);
    }

    /** HEAD /{projectKey}/reviews/{ID} [operationId: head.by.projectKey.reviews.by.ID] */
    /**
     * Check if Review exists by ID
     *
     * Checks if a Review exists with the provided `id`. Returns a `200` status if the Review exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\Reviews\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Reviews::class)->headByID($identifier);
    }

    /** POST /{projectKey}/reviews/{ID} [operationId: post.by.projectKey.reviews.by.ID] */
    /**
     * Update Review by ID
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\Reviews\ByID $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\Reviews\ByID $params): \CommercetoolsSDK\DTOs\Review
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Reviews::class)->postByID($identifier, $params);
    }
}
