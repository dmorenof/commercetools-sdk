<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\DiscountGroups;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/discount-groups/key={key} [operationId: delete.by.projectKey.discount-groups.key={key}] */
    /**
     * Delete DiscountGroup by Key
     *
     * Deletes a DiscountGroup in the Project.
     * This request generates the [DiscountGroupDeleted](ctp:api:type:DiscountGroupDeletedMessage) Message.
     *
     * If the DiscountGroup is referenced by a CartDiscount, a [ReferenceExists](ctp:api:type:ReferenceExistsError) error is returned.
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\DiscountGroups\KeyKey $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\DiscountGroups\KeyKey $params): \CommercetoolsSDK\DTOs\Discount\Group
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\DiscountGroups\KeyKey::class)->delete($identifier, $params);
    }

    /** GET /{projectKey}/discount-groups/key={key} [operationId: get.by.projectKey.discount-groups.key={key}] */
    /**
     * Get DiscountGroup by Key
     *
     * Retrieves a DiscountGroup with the provided `key`.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\DiscountGroups\KeyKey $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\DiscountGroups\KeyKey $params = null): \CommercetoolsSDK\DTOs\Discount\Group
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\DiscountGroups\KeyKey::class)->get($identifier, $params);
    }

    /** HEAD /{projectKey}/discount-groups/key={key} [operationId: head.by.projectKey.discount-groups.key={key}] */
    /**
     * Check if DiscountGroup exists by Key
     *
     * Checks if a DiscountGroup exists with the provided `key`.
     * Returns a `200` status if a DiscountGroup exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\DiscountGroups\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\DiscountGroups\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/discount-groups/key={key} [operationId: post.by.projectKey.discount-groups.key={key}] */
    /**
     * Update DiscountGroup by Key
     *
     * Updates a DiscountGroup in the Project using one or more [update actions](/api/projects/discount-groups#update-actions).
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\DiscountGroups\KeyKey $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\DiscountGroups\KeyKey $params): \CommercetoolsSDK\DTOs\Discount\Group
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\DiscountGroups\KeyKey::class)->post($identifier, $params);
    }
}
