<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\CartDiscounts;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/cart-discounts/key={key} [operationId: delete.by.projectKey.cart-discounts.key={key}] */
    /**
     * Delete CartDiscount by Key
     *
     * Deleting a Cart Discount produces the [CartDiscountDeleted](ctp:api:type:CartDiscountDeletedMessage) Message.
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\CartDiscounts\KeyKey $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\CartDiscounts\KeyKey $params): \CommercetoolsSDK\DTOs\Cart\Discount
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\CartDiscounts\KeyKey::class)->delete($identifier, $params);
    }

    /** GET /{projectKey}/cart-discounts/key={key} [operationId: get.by.projectKey.cart-discounts.key={key}] */
    /**
     * Get CartDiscount by Key
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\CartDiscounts\KeyKey $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\CartDiscounts\KeyKey $params = null): \CommercetoolsSDK\DTOs\Cart\Discount
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\CartDiscounts\KeyKey::class)->get($identifier, $params);
    }

    /** HEAD /{projectKey}/cart-discounts/key={key} [operationId: head.by.projectKey.cart-discounts.key={key}] */
    /**
     * Check if CartDiscount exists by Key
     *
     * Checks if a CartDiscount exists with the provided `key`. Returns a `200` status if the CartDiscount exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\CartDiscounts\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\CartDiscounts\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/cart-discounts/key={key} [operationId: post.by.projectKey.cart-discounts.key={key}] */
    /**
     * Update CartDiscount by Key
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\CartDiscounts\KeyKey $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\CartDiscounts\KeyKey $params): \CommercetoolsSDK\DTOs\Cart\Discount
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\CartDiscounts\KeyKey::class)->post($identifier, $params);
    }
}
