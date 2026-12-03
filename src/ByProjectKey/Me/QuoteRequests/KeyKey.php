<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Me\QuoteRequests;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/me/quote-requests/key={key} [operationId: get.by.projectKey.me.quote-requests.key={key}] */
    /**
     * Get My QuoteRequest by Key
     *
     * Retrieves a QuoteRequest with the provided `key` for the authenticated Customer.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\Me\QuoteRequests\KeyKey $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\Me\QuoteRequests\KeyKey $params = null): \CommercetoolsSDK\DTOs\Quote\Request
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\QuoteRequests\KeyKey::class)->get($identifier, $params);
    }

    /** HEAD /{projectKey}/me/quote-requests/key={key} [operationId: head.by.projectKey.me.quote-requests.key={key}] */
    /**
     * Check if My QuoteRequest exists by Key
     *
     * Checks if a QuoteRequest exists with the provided `key` for the authenticated Customer.
     * Returns a `200 OK` status if the QuoteRequest exists or a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\Me\QuoteRequests\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\QuoteRequests\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/me/quote-requests/key={key} [operationId: post.by.projectKey.me.quote-requests.key={key}] */
    /**
     * Update My QuoteRequest by Key
     *
     * Updates a QuoteRequest for the authenticated Customer using one or more [update actions](/api/projects/quote-requests#update-actions).
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\Me\QuoteRequests\KeyKey $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\Me\QuoteRequests\KeyKey $params): \CommercetoolsSDK\DTOs\Quote\Request
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\QuoteRequests\KeyKey::class)->post($identifier, $params);
    }
}
