<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class Payments extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/payments [operationId: get.by.projectKey.payments] */
    /**
     * Query Payments
     *
     * Retrieves Payments in the Project.
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\GetParams\ByProjectKey\Payments $params = null): \CommercetoolsSDK\DTOs\Payment\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Payments::class)->get($projectKey, $params);
    }

    /** HEAD /{projectKey}/payments [operationId: head.by.projectKey.payments] */
    /**
     * Check if Payment exists by Query Predicate
     *
     * Checks if one or more Payments exist for the provided query predicate. Returns a `200` status if any Payments match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\HeadParams\ByProjectKey\Payments $params = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Payments::class)->head($projectKey, $params);
    }

    /** POST /{projectKey}/payments [operationId: post.by.projectKey.payments] */
    /**
     * Create Payment
     *
     * Creates a Payment in the Project.
     * Creating a Payment produces the [PaymentCreated](ctp:api:type:PaymentCreatedMessage) Message.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\PostParams\ByProjectKey\Payments $params): \CommercetoolsSDK\DTOs\Payment
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Payments::class)->post($projectKey, $params);
    }

    /** DELETE /{projectKey}/payments/{ID} [operationId: delete.by.projectKey.payments.by.ID] */
    /**
     * Delete Payment by ID
     *
     * Deletes a Payment in the Project.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\Payments\ByID $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\Payments\ByID $params): \CommercetoolsSDK\DTOs\Payment
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Payments::class)->deleteByID($identifier, $params);
    }

    /** GET /{projectKey}/payments/{ID} [operationId: get.by.projectKey.payments.by.ID] */
    /**
     * Get Payment by ID
     *
     * Retrieves a Payment with the provided `id`.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\Payments\ByID $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\Payments\ByID $params = null): \CommercetoolsSDK\DTOs\Payment
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Payments::class)->getByID($identifier, $params);
    }

    /** HEAD /{projectKey}/payments/{ID} [operationId: head.by.projectKey.payments.by.ID] */
    /**
     * Check if Payment exists by ID
     *
     * Checks if a Payment exists with the provided `id`. Returns a `200` status if the Payment exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\Payments\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Payments::class)->headByID($identifier);
    }

    /** POST /{projectKey}/payments/{ID} [operationId: post.by.projectKey.payments.by.ID] */
    /**
     * Update Payment by ID
     *
     * Updates a Payment in the Project using one or more [update actions](/api/projects/payments#update-actions).
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\Payments\ByID $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\Payments\ByID $params): \CommercetoolsSDK\DTOs\Payment
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Payments::class)->postByID($identifier, $params);
    }
}
