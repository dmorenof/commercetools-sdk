<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Me;

final class Payments extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/me/payments [operationId: get.by.projectKey.me.payments] */
    /**
     * Query My Payments
     *
     * Retrieves [Payments](/projects/me-payments#mypayment) for the authenticated Customer or anonymous user.
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\GetParams\ByProjectKey\Me\Payments $params = null): \CommercetoolsSDK\DTOs\My\PaymentPagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\Payments::class)->get($projectKey, $params);
    }

    /** HEAD /{projectKey}/me/payments [operationId: head.by.projectKey.me.payments] */
    /**
     * Check if My Payment exists by Query Predicate
     *
     * Checks if one or more [Payments](/projects/me-payments#mypayment) exist for the provided query predicate for the authenticated Customer or anonymous user. Returns a `200` status if any Payments match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\HeadParams\ByProjectKey\Me\Payments $params = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\Payments::class)->head($projectKey, $params);
    }

    /** POST /{projectKey}/me/payments [operationId: post.by.projectKey.me.payments] */
    /**
     * Create My Payment
     *
     * Creates a Payment for the authenticated Customer or anonymous user.
     * Creating a Payment produces the [PaymentCreated](ctp:api:type:PaymentCreatedMessage) Message.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\PostParams\ByProjectKey\Me\Payments $params): \CommercetoolsSDK\DTOs\My\Payment
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\Payments::class)->post($projectKey, $params);
    }

    /** DELETE /{projectKey}/me/payments/{ID} [operationId: delete.by.projectKey.me.payments.by.ID] */
    /**
     * Delete My Payment by ID
     *
     * Deletes a Payment with the provided `id` for the authenticated Customer or anonymous user.
     * You can only delete a Payment if it has no [Transactions](ctp:api:type:Transaction).
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\Me\Payments\ByID $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\Me\Payments\ByID $params): \CommercetoolsSDK\DTOs\My\Payment
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\Payments::class)->deleteByID($identifier, $params);
    }

    /** GET /{projectKey}/me/payments/{ID} [operationId: get.by.projectKey.me.payments.by.ID] */
    /**
     * Get My Payment by ID
     *
     * Retrieves a Payment with the provided `id` for the authenticated Customer or anonymous user.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\Me\Payments\ByID $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\Me\Payments\ByID $params = null): \CommercetoolsSDK\DTOs\My\Payment
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\Payments::class)->getByID($identifier, $params);
    }

    /** HEAD /{projectKey}/me/payments/{ID} [operationId: head.by.projectKey.me.payments.by.ID] */
    /**
     * Check if My Payment exists by ID
     *
     * Checks if a Payment exists with the provided `id` for the authenticated Customer or anonymous user. Returns a `200` status if the Payment exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\Me\Payments\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\Payments::class)->headByID($identifier);
    }

    /** POST /{projectKey}/me/payments/{ID} [operationId: post.by.projectKey.me.payments.by.ID] */
    /**
     * Update My Payment by ID
     *
     * Updates a Payment for the authenticated Customer or anonymous user using one or more [update actions](/api/projects/me-payments#update-actions).
     * You can only update a Payment if it has no [Transactions](ctp:api:type:Transaction).
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\Me\Payments\ByID $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\Me\Payments\ByID $params): \CommercetoolsSDK\DTOs\My\Payment
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\Payments::class)->postByID($identifier, $params);
    }
}
