<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\TaxCategories;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/tax-categories/key={key} [operationId: delete.by.projectKey.tax-categories.key={key}] */
    /**
     * Delete TaxCategory by Key
     *
     * If the TaxCategory is referenced by a resource, a [ReferenceExists](ctp:api:type:ReferenceExistsError) error is returned.
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\TaxCategories\KeyKey $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\TaxCategories\KeyKey $params): \CommercetoolsSDK\DTOs\TaxCategory
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\TaxCategories\KeyKey::class)->delete($identifier, $params);
    }

    /** GET /{projectKey}/tax-categories/key={key} [operationId: get.by.projectKey.tax-categories.key={key}] */
    /**
     * Get TaxCategory by Key
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\TaxCategories\KeyKey $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\TaxCategories\KeyKey $params = null): \CommercetoolsSDK\DTOs\TaxCategory
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\TaxCategories\KeyKey::class)->get($identifier, $params);
    }

    /** HEAD /{projectKey}/tax-categories/key={key} [operationId: head.by.projectKey.tax-categories.key={key}] */
    /**
     * Check if TaxCategory exists by Key
     *
     * Checks if a TaxCategory exists with the provided `key`. Returns a `200` status if the Tax Category exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\TaxCategories\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\TaxCategories\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/tax-categories/key={key} [operationId: post.by.projectKey.tax-categories.key={key}] */
    /**
     * Update TaxCategory by Key
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\TaxCategories\KeyKey $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\TaxCategories\KeyKey $params): \CommercetoolsSDK\DTOs\TaxCategory
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\TaxCategories\KeyKey::class)->post($identifier, $params);
    }
}
