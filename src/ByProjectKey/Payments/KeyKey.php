<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Payments;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/payments/key={key} [operationId: delete.by.projectKey.payments.key={key}] */
    /**
     * Delete Payment by Key
     *
     * Deletes a Payment in the Project.
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\Payments\KeyKey $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\Payments\KeyKey $params): \CommercetoolsSDK\DTOs\Payment
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Payments\KeyKey::class)->delete($identifier, $params);
    }

    /** GET /{projectKey}/payments/key={key} [operationId: get.by.projectKey.payments.key={key}] */
    /**
     * Get Payment by Key
     *
     * Retrieves a Payment with the provided `key`.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\Payments\KeyKey $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\Payments\KeyKey $params = null): \CommercetoolsSDK\DTOs\Payment
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Payments\KeyKey::class)->get($identifier, $params);
    }

    /** HEAD /{projectKey}/payments/key={key} [operationId: head.by.projectKey.payments.key={key}] */
    /**
     * Check if Payment exists by Key
     *
     * Checks if a Payment exists with the provided `key`. Returns a `200` status if the Payment exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\Payments\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Payments\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/payments/key={key} [operationId: post.by.projectKey.payments.key={key}] */
    /**
     * Update Payment by Key
     *
     * Updates a Payment in the Project using one or more [update actions](/api/projects/payments#update-actions).
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\Payments\KeyKey $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\Payments\KeyKey $params): \CommercetoolsSDK\DTOs\Payment
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Payments\KeyKey::class)->post($identifier, $params);
    }
}
