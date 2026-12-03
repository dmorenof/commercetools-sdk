<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Stores;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/stores/key={key} [operationId: delete.by.projectKey.stores.key={key}] */
    /**
     * Delete Store by Key
     *
     * If the Store is referenced by a resource, a [ReferenceExists](ctp:api:type:ReferenceExistsError) error is returned.
     *
     * To avoid dependency conflicts, first delete all active and anonymous Carts that reference the Store, then delete all Orders.
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\Stores\KeyKey $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\Stores\KeyKey $params): \CommercetoolsSDK\DTOs\Store
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Stores\KeyKey::class)->delete($identifier, $params);
    }

    /** GET /{projectKey}/stores/key={key} [operationId: get.by.projectKey.stores.key={key}] */
    /**
     * Get Store by Key
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\Stores\KeyKey $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\Stores\KeyKey $params = null): \CommercetoolsSDK\DTOs\Store
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Stores\KeyKey::class)->get($identifier, $params);
    }

    /** HEAD /{projectKey}/stores/key={key} [operationId: head.by.projectKey.stores.key={key}] */
    /**
     * Check if Store exists by Key
     *
     * Checks if a Store exists with the provided `key`. Returns a `200` status if the Store exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\Stores\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Stores\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/stores/key={key} [operationId: post.by.projectKey.stores.key={key}] */
    /**
     * Update Store by Key
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\Stores\KeyKey $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\Stores\KeyKey $params): \CommercetoolsSDK\DTOs\Store
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Stores\KeyKey::class)->post($identifier, $params);
    }
}
