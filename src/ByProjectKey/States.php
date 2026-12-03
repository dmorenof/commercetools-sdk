<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class States extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/states [operationId: get.by.projectKey.states] */
    /**
     * Query States
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\GetParams\ByProjectKey\States $params = null): \CommercetoolsSDK\DTOs\State\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\States::class)->get($projectKey, $params);
    }

    /** HEAD /{projectKey}/states [operationId: head.by.projectKey.states] */
    /**
     * Check if State exists by Query Predicate
     *
     * Checks if one or more States exist for the provided query predicate. Returns a `200` status if any States match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\HeadParams\ByProjectKey\States $params = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\States::class)->head($projectKey, $params);
    }

    /** POST /{projectKey}/states [operationId: post.by.projectKey.states] */
    /**
     * Create State
     */
    public static function post(string $projectKey, \CommercetoolsSDK\PostParams\ByProjectKey\States $params): \CommercetoolsSDK\DTOs\State
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\States::class)->post($projectKey, $params);
    }

    /** DELETE /{projectKey}/states/{ID} [operationId: delete.by.projectKey.states.by.ID] */
    /**
     * Delete State by ID
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\States\ByID $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\States\ByID $params): \CommercetoolsSDK\DTOs\State
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\States::class)->deleteByID($identifier, $params);
    }

    /** GET /{projectKey}/states/{ID} [operationId: get.by.projectKey.states.by.ID] */
    /**
     * Get State by ID
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\States\ByID $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\States\ByID $params = null): \CommercetoolsSDK\DTOs\State
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\States::class)->getByID($identifier, $params);
    }

    /** HEAD /{projectKey}/states/{ID} [operationId: head.by.projectKey.states.by.ID] */
    /**
     * Check if State exists by ID
     *
     * Checks if a State exists with the provided `id`. Returns a `200` status if the State exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\States\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\States::class)->headByID($identifier);
    }

    /** POST /{projectKey}/states/{ID} [operationId: post.by.projectKey.states.by.ID] */
    /**
     * Update State by ID
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\States\ByID $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\States\ByID $params): \CommercetoolsSDK\DTOs\State
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\States::class)->postByID($identifier, $params);
    }
}
