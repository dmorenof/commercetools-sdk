<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class Channels extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/channels [operationId: get.by.projectKey.channels] */
    /**
     * Query Channels
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\GetParams\ByProjectKey\Channels $params = null): \CommercetoolsSDK\DTOs\Channel\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Channels::class)->get($projectKey, $params);
    }

    /** HEAD /{projectKey}/channels [operationId: head.by.projectKey.channels] */
    /**
     * Check if Channel exists by Query Predicate
     *
     * Checks if one or more Channels exist for the provided query predicate. Returns a `200` status if any Channels match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\HeadParams\ByProjectKey\Channels $params = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Channels::class)->head($projectKey, $params);
    }

    /** POST /{projectKey}/channels [operationId: post.by.projectKey.channels] */
    /**
     * Create Channel
     */
    public static function post(string $projectKey, \CommercetoolsSDK\PostParams\ByProjectKey\Channels $params): \CommercetoolsSDK\DTOs\Channel
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Channels::class)->post($projectKey, $params);
    }

    /** DELETE /{projectKey}/channels/{ID} [operationId: delete.by.projectKey.channels.by.ID] */
    /**
     * Delete Channel by ID
     *
     * If the Channel is referenced by a resource, a [ReferenceExists](ctp:api:type:ReferenceExistsError) error is returned.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\Channels\ByID $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\Channels\ByID $params): \CommercetoolsSDK\DTOs\Channel
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Channels::class)->deleteByID($identifier, $params);
    }

    /** GET /{projectKey}/channels/{ID} [operationId: get.by.projectKey.channels.by.ID] */
    /**
     * Get Channel by ID
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\Channels\ByID $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\Channels\ByID $params = null): \CommercetoolsSDK\DTOs\Channel
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Channels::class)->getByID($identifier, $params);
    }

    /** HEAD /{projectKey}/channels/{ID} [operationId: head.by.projectKey.channels.by.ID] */
    /**
     * Check if Channel exists by ID
     *
     * Checks if a Channel exists with the provided `id`. Returns a `200` status if the Channel exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\Channels\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Channels::class)->headByID($identifier);
    }

    /** POST /{projectKey}/channels/{ID} [operationId: post.by.projectKey.channels.by.ID] */
    /**
     * Update Channel by ID
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\Channels\ByID $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\Channels\ByID $params): \CommercetoolsSDK\DTOs\Channel
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Channels::class)->postByID($identifier, $params);
    }
}
