<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Variants;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/variants/key={key} [operationId: delete.by.projectKey.variants.key={key}] */
    /**
     * Delete Variant by Key
     *
     * Deletes a Variant identified by its key.
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\Variants\KeyKey $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\Variants\KeyKey $params): \CommercetoolsSDK\DTOs\Variant
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Variants\KeyKey::class)->delete($identifier, $params);
    }

    /** GET /{projectKey}/variants/key={key} [operationId: get.by.projectKey.variants.key={key}] */
    /**
     * Get Variant by Key
     *
     * Retrieves a Variant by its key.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\Variants\KeyKey $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\Variants\KeyKey $params = null): \CommercetoolsSDK\DTOs\Variant
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Variants\KeyKey::class)->get($identifier, $params);
    }

    /** HEAD /{projectKey}/variants/key={key} [operationId: head.by.projectKey.variants.key={key}] */
    /**
     * Check if Variant exists by Key
     *
     * Checks if a Variant exists by its key.
     * Returns a `200` status if the Variant exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\Variants\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Variants\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/variants/key={key} [operationId: post.by.projectKey.variants.key={key}] */
    /**
     * Update Variant by Key
     *
     * Updates a Variant identified by its key.
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\Variants\KeyKey $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\Variants\KeyKey $params): \CommercetoolsSDK\DTOs\Variant
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Variants\KeyKey::class)->post($identifier, $params);
    }
}
