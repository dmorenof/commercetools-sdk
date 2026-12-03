<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class ApiClients extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/api-clients [operationId: get.by.projectKey.api-clients] */
    /**
     * Query ApiClients
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\GetParams\ByProjectKey\ApiClients $params = null): \CommercetoolsSDK\DTOs\ApiClient\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ApiClients::class)->get($projectKey, $params);
    }

    /** HEAD /{projectKey}/api-clients [operationId: head.by.projectKey.api-clients] */
    /**
     * Check if ApiClient exists by Query Predicate
     *
     * Checks if an API Client exists for the provided query predicate. Returns a `200` status if any API Clients match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\HeadParams\ByProjectKey\ApiClients $params = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ApiClients::class)->head($projectKey, $params);
    }

    /** POST /{projectKey}/api-clients [operationId: post.by.projectKey.api-clients] */
    /**
     * Create ApiClient
     */
    public static function post(string $projectKey, \CommercetoolsSDK\PostParams\ByProjectKey\ApiClients $params): \CommercetoolsSDK\DTOs\ApiClient
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ApiClients::class)->post($projectKey, $params);
    }

    /** DELETE /{projectKey}/api-clients/{ID} [operationId: delete.by.projectKey.api-clients.by.ID] */
    /**
     * Delete ApiClient by ID
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\ApiClients\ByID $identifier): \CommercetoolsSDK\DTOs\ApiClient
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ApiClients::class)->deleteByID($identifier);
    }

    /** GET /{projectKey}/api-clients/{ID} [operationId: get.by.projectKey.api-clients.by.ID] */
    /**
     * Get ApiClient by ID
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\ApiClients\ByID $identifier): \CommercetoolsSDK\DTOs\ApiClient
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ApiClients::class)->getByID($identifier);
    }

    /** HEAD /{projectKey}/api-clients/{ID} [operationId: head.by.projectKey.api-clients.by.ID] */
    /**
     * Check if ApiClient exists by ID
     *
     * Checks if an API Client exists with the provided `id`. Returns a `200` status if the API Client exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\ApiClients\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ApiClients::class)->headByID($identifier);
    }
}
