<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Me;

final class Orders extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/me/orders [operationId: get.by.projectKey.me.orders] */
    /**
     * Query My Orders
     *
     * Retrieves Orders for the authenticated Customer or anonymous user.
     *
     * A [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned in the following scenarios:
     *
     * - If no Orders exist for the provided query predicate.
     * - If an Order exists but does not have a `customerId` that matches the [customer:{id}](/scopes#internal-oauth) scope, or `anonymousId` that matches the [anonymous_id:{id}](/scopes#internal-oauth) scope.
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\GetParams\ByProjectKey\Me\Orders $params = null): \CommercetoolsSDK\DTOs\Order\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\Orders::class)->get($projectKey, $params);
    }

    /** HEAD /{projectKey}/me/orders [operationId: head.by.projectKey.me.orders] */
    /**
     * Check if My Order exists by Query Predicate
     *
     * Checks if one or more Orders exist for the provided query predicate for the authenticated Customer or anonymous user. Returns a `200` status if successful.
     *
     * A [Not Found](/api/errors#404-not-found) error is returned in the following scenarios:
     *
     * - If no Orders exist that match the provided query predicate.
     * - If one or more Orders exist but don't have either a `customerId` that matches the [customer:{id}](/scopes#internal-oauth) scope, or an `anonymousId` that matches the [anonymous_id:{id}](/scopes#internal-oauth) scope.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\HeadParams\ByProjectKey\Me\Orders $params = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\Orders::class)->head($projectKey, $params);
    }

    /** POST /{projectKey}/me/orders [operationId: post.by.projectKey.me.orders] */
    /**
     * Create My Order
     *
     * Creates an Order from a Cart for the Customer or anonymous user. The `customerId` or `anonymousId` field on the Order is automatically set based on the [customer:{id}](/scopes#internal-oauth) or [anonymous_id:{id}](/scopes#internal-oauth) scope.
     *
     * The Cart must have a shipping address set.
     *
     * When creating [B2B Orders](/business-units-and-associates-overview#b2b-resources), the Customer must have the `CreateMyOrdersFromMyCarts` [Permission](ctp:api:type:Permission).
     *
     * If the Cart's `customerId` does not match the [customer:{id}](/scopes#internal-oauth) scope, or the `anonymousId` does not match the [anonymous_id:{id}](/scopes#internal-oauth) scope, a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned.
     *
     * Creating an Order produces the [OrderCreated](ctp:api:type:OrderCreatedMessage) Message.
     *
     * If a server-side problem occurs, indicated by a 500 Internal Server Error HTTP response, the Order creation may still successfully complete after the error is returned.
     * If you receive this error, you should verify the status of the Order by querying a unique identifier supplied during the creation request, such as the Order number.
     *
     * Specific Error Codes:
     *
     * - [AssociateMissingPermission](ctp:api:type:AssociateMissingPermissionError)
     * - [DiscountCodeNonApplicable](ctp:api:type:DiscountCodeNonApplicableError)
     * - [InvalidItemShippingDetails](ctp:api:type:InvalidItemShippingDetailsError)
     * - [OutOfStock](ctp:api:type:OutOfStockError)
     * - [PriceChanged](ctp:api:type:PriceChangedError)
     * - [ShippingMethodDoesNotMatchCart](ctp:api:type:ShippingMethodDoesNotMatchCartError)
     * - [MatchingPriceNotFound](ctp:api:type:MatchingPriceNotFoundError)
     * - [MissingTaxRateForCountry](ctp:api:type:MissingTaxRateForCountryError)
     */
    public static function post(string $projectKey, \CommercetoolsSDK\PostParams\ByProjectKey\Me\Orders $params): \CommercetoolsSDK\DTOs\Order
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\Orders::class)->post($projectKey, $params);
    }

    /** GET /{projectKey}/me/orders/{ID} [operationId: get.by.projectKey.me.orders.by.ID] */
    /**
     * Get My Order by ID
     *
     * Retrieves an Order with the provided `id` for the authenticated Customer or anonymous user. Returns a `200` status if successful.
     *
     * A [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned in the following scenarios:
     *
     * - If no Order exists for the provided `id`.
     * - If the Order exists but does not have either a `customerId` that matches the [customer:{id}](/scopes#internal-oauth) scope, or an `anonymousId` that matches the [anonymous_id:{id}](/scopes#internal-oauth) scope.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\Me\Orders\ByID $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\Me\Orders\ByID $params = null): \CommercetoolsSDK\DTOs\Order
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\Orders::class)->getByID($identifier, $params);
    }

    /** HEAD /{projectKey}/me/orders/{ID} [operationId: head.by.projectKey.me.orders.by.ID] */
    /**
     * Check if My Order exists by ID
     *
     * Checks if an Order exists with the provided `id` for the authenticated Customer or anonymous user. Returns a `200` status if successful.
     *
     * A [Not Found](/api/errors#404-not-found) error is returned in the following scenarios:
     *
     * - If no Order exists for the provided `id`.
     * - If the Order exists but does not have either a `customerId` that matches the [customer:{id}](/scopes#internal-oauth) scope, or an `anonymousId` that matches the [anonymous_id:{id}](/scopes#internal-oauth) scope.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\Me\Orders\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\Orders::class)->headByID($identifier);
    }
}
