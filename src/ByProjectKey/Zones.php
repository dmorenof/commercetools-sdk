<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class Zones extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/zones [operationId: get.by.projectKey.zones] */
    /**
     * Query Zones
     *
     * Retrieves all Zones in the Project.
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\GetParams\ByProjectKey\Zones $params = null): \CommercetoolsSDK\DTOs\Zone\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Zones::class)->get($projectKey, $params);
    }

    /** HEAD /{projectKey}/zones [operationId: head.by.projectKey.zones] */
    /**
     * Check if Zone exists by Query Predicate
     *
     * Checks if one or more Zones exist for the provided query predicate. Returns a `200 OK` status if any Zones match the query predicate, or a [Not Found](/api/errors#404-not-found) error otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\HeadParams\ByProjectKey\Zones $params = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Zones::class)->head($projectKey, $params);
    }

    /** POST /{projectKey}/zones [operationId: post.by.projectKey.zones] */
    /**
     * Create Zone
     *
     * Creates a Zone in the Project.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\PostParams\ByProjectKey\Zones $params): \CommercetoolsSDK\DTOs\Zone
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Zones::class)->post($projectKey, $params);
    }

    /** DELETE /{projectKey}/zones/{ID} [operationId: delete.by.projectKey.zones.by.ID] */
    /**
     * Delete Zone by ID
     *
     * Deletes a Zone in the Project.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\Zones\ByID $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\Zones\ByID $params): \CommercetoolsSDK\DTOs\Zone
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Zones::class)->deleteByID($identifier, $params);
    }

    /** GET /{projectKey}/zones/{ID} [operationId: get.by.projectKey.zones.by.ID] */
    /**
     * Get Zone by ID
     *
     * Retrieves a Zone with the provided `id`.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\Zones\ByID $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\Zones\ByID $params = null): \CommercetoolsSDK\DTOs\Zone
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Zones::class)->getByID($identifier, $params);
    }

    /** HEAD /{projectKey}/zones/{ID} [operationId: head.by.projectKey.zones.by.ID] */
    /**
     * Check if Zone exists by ID
     *
     * Checks if a Zone exists with the provided `id`. Returns a `200 OK` status if the Zone exists or a [Not Found](/api/errors#404-not-found) error otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\Zones\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Zones::class)->headByID($identifier);
    }

    /** POST /{projectKey}/zones/{ID} [operationId: post.by.projectKey.zones.by.ID] */
    /**
     * Update Zone by ID
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\Zones\ByID $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\Zones\ByID $params): \CommercetoolsSDK\DTOs\Zone
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Zones::class)->postByID($identifier, $params);
    }
}
