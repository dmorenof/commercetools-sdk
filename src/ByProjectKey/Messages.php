<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class Messages extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/messages [operationId: get.by.projectKey.messages] */
    /**
     * Query Messages
     *
     * Deprecated OAuth 2.0 Scope: `view_orders:{projectKey}`
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\GetParams\ByProjectKey\Messages $params = null): \CommercetoolsSDK\DTOs\Message\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Messages::class)->get($projectKey, $params);
    }

    /** HEAD /{projectKey}/messages [operationId: head.by.projectKey.messages] */
    /**
     * Check if Message exists by Query Predicate
     *
     * Checks if one or more Messages exist for the provided query predicate. Returns a `200` status if any Messages match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\HeadParams\ByProjectKey\Messages $params = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Messages::class)->head($projectKey, $params);
    }

    /** GET /{projectKey}/messages/{ID} [operationId: get.by.projectKey.messages.by.ID] */
    /**
     * Get Message by ID
     *
     * Deprecated OAuth 2.0 Scope: `view_orders:{projectKey}`
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\Messages\ByID $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\Messages\ByID $params = null): \CommercetoolsSDK\DTOs\Message
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Messages::class)->getByID($identifier, $params);
    }

    /** HEAD /{projectKey}/messages/{ID} [operationId: head.by.projectKey.messages.by.ID] */
    /**
     * Check if Message exists by ID
     *
     * Checks if a Message exists with the provided `id`. Returns a `200` status if the Message exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\Messages\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Messages::class)->headByID($identifier);
    }
}
