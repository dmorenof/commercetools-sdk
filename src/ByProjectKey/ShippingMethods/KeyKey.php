<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\ShippingMethods;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/shipping-methods/key={key} [operationId: delete.by.projectKey.shipping-methods.key={key}] */
    /**
     * Delete ShippingMethod by Key
     *
     * Deletes a ShippingMethod in the Project.
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\ShippingMethods\KeyKey $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\ShippingMethods\KeyKey $params): \CommercetoolsSDK\DTOs\ShippingMethod
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ShippingMethods\KeyKey::class)->delete($identifier, $params);
    }

    /** GET /{projectKey}/shipping-methods/key={key} [operationId: get.by.projectKey.shipping-methods.key={key}] */
    /**
     * Get ShippingMethod by Key
     *
     * Retrieves a ShippingMethod with the provided `key`.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\ShippingMethods\KeyKey $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\ShippingMethods\KeyKey $params = null): \CommercetoolsSDK\DTOs\ShippingMethod
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ShippingMethods\KeyKey::class)->get($identifier, $params);
    }

    /** HEAD /{projectKey}/shipping-methods/key={key} [operationId: head.by.projectKey.shipping-methods.key={key}] */
    /**
     * Check if ShippingMethod exists by Key
     *
     * Checks if a ShippingMethod exists with the provided `key`. Returns a `200 OK` status if the ShippingMethod exists or a [Not Found](/api/errors#404-not-found) error otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\ShippingMethods\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ShippingMethods\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/shipping-methods/key={key} [operationId: post.by.projectKey.shipping-methods.key={key}] */
    /**
     * Update ShippingMethod by Key
     *
     * Updates a ShippingMethod in the Project using one or more [update actions](/api/projects/shippingMethods#update-actions).
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\ShippingMethods\KeyKey $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\ShippingMethods\KeyKey $params): \CommercetoolsSDK\DTOs\ShippingMethod
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ShippingMethods\KeyKey::class)->post($identifier, $params);
    }
}
