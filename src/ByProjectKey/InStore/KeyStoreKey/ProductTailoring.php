<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey;

final class ProductTailoring extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/in-store/key={storeKey}/product-tailoring [operationId: get.by.projectKey.in-store.key={storeKey}.product-tailoring] */
    /**
     * Query ProductTailoring in Store
     *
     * Queries Product Tailoring in a specific [Store](ctp:api:type:Store).
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\ProductTailoring $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\InStore\KeyStoreKey\ProductTailoring $params = null): \CommercetoolsSDK\DTOs\Product\TailoringPagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\ProductTailoring::class)->get($identifier, $params);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/product-tailoring [operationId: post.by.projectKey.in-store.key={storeKey}.product-tailoring] */
    /**
     * Create ProductTailoring in Store
     *
     * Creates a [ProductTailoring](ctp:api:type:ProductTailoring) in the [Store](ctp:api:type:Store) specified by `storeKey`.
     * When using this endpoint the ProductTailoring's `store` field is always set to the [Store](ctp:api:type:Store) specified in the path parameter.
     *
     * Generates the [ProductTailoringCreated](ctp:api:type:ProductTailoringCreatedMessage) Message.
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\ProductTailoring $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\InStore\KeyStoreKey\ProductTailoring $params): \CommercetoolsSDK\DTOs\Product\Tailoring
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\ProductTailoring::class)->post($identifier, $params);
    }
}
