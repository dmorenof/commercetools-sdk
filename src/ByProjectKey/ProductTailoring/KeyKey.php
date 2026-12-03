<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\ProductTailoring;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/product-tailoring/key={key} [operationId: delete.by.projectKey.product-tailoring.key={key}] */
    /**
     * Delete ProductTailoring by Key
     *
     * Generates the [ProductTailoringDeleted](ctp:api:type:ProductTailoringDeletedMessage) Message.
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\ProductTailoring\KeyKey $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\ProductTailoring\KeyKey $params): \CommercetoolsSDK\DTOs\Product\Tailoring
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductTailoring\KeyKey::class)->delete($identifier, $params);
    }

    /** GET /{projectKey}/product-tailoring/key={key} [operationId: get.by.projectKey.product-tailoring.key={key}] */
    /**
     * Get ProductTailoring by Key
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\ProductTailoring\KeyKey $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\ProductTailoring\KeyKey $params = null): \CommercetoolsSDK\DTOs\Product\Tailoring
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductTailoring\KeyKey::class)->get($identifier, $params);
    }

    /** POST /{projectKey}/product-tailoring/key={key} [operationId: post.by.projectKey.product-tailoring.key={key}] */
    /**
     * Update ProductTailoring by Key
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\ProductTailoring\KeyKey $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\ProductTailoring\KeyKey $params): \CommercetoolsSDK\DTOs\Product\Tailoring
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductTailoring\KeyKey::class)->post($identifier, $params);
    }
}
