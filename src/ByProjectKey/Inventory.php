<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class Inventory extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/inventory [operationId: get.by.projectKey.inventory] */
    /**
     * Query InventoryEntries
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\GetParams\ByProjectKey\Inventory $params = null): \CommercetoolsSDK\DTOs\InventoryPagedQueryResponse
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Inventory::class)->get($projectKey, $params);
    }

    /** HEAD /{projectKey}/inventory [operationId: head.by.projectKey.inventory] */
    /**
     * Check if InventoryEntry exists by Query Predicate
     *
     * Checks if one or more InventoryEntries exist for the provided query predicate. Returns a `200` status if any Inventory Entries match the Query Predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\HeadParams\ByProjectKey\Inventory $params = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Inventory::class)->head($projectKey, $params);
    }

    /** POST /{projectKey}/inventory [operationId: post.by.projectKey.inventory] */
    /**
     * Create InventoryEntry
     *
     * Creates an InventoryEntry in the Project. Only one InventoryEntry can be created for a combination of a SKU and a supply channel.
     *
     * If quantity limits are provided, existing Line Items that reference a Product Variant with an SKU that matches the Inventory Entry can be affected. For more information, see [Quantity limits](/api/inventory-apis-overview#quantity-limits).
     *
     * Produces the [InventoryEntryCreated](ctp:api:type:InventoryEntryCreatedMessage) Message.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\PostParams\ByProjectKey\Inventory $params): \CommercetoolsSDK\DTOs\InventoryEntry
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Inventory::class)->post($projectKey, $params);
    }

    /** DELETE /{projectKey}/inventory/{ID} [operationId: delete.by.projectKey.inventory.by.ID] */
    /**
     * Delete InventoryEntry by ID
     *
     * Produces the [InventoryEntryDeleted](ctp:api:type:InventoryEntryDeletedMessage) Message.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\Inventory\ByID $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\Inventory\ByID $params): \CommercetoolsSDK\DTOs\InventoryEntry
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Inventory::class)->deleteByID($identifier, $params);
    }

    /** GET /{projectKey}/inventory/{ID} [operationId: get.by.projectKey.inventory.by.ID] */
    /**
     * Get InventoryEntry by ID
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\Inventory\ByID $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\Inventory\ByID $params = null): \CommercetoolsSDK\DTOs\InventoryEntry
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Inventory::class)->getByID($identifier, $params);
    }

    /** HEAD /{projectKey}/inventory/{ID} [operationId: head.by.projectKey.inventory.by.ID] */
    /**
     * Check if InventoryEntry exists by ID
     *
     * Checks if an InventoryEntry exists with the provided `id`. Returns a `200` status if the InventoryEntry exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\Inventory\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Inventory::class)->headByID($identifier);
    }

    /** POST /{projectKey}/inventory/{ID} [operationId: post.by.projectKey.inventory.by.ID] */
    /**
     * Update InventoryEntry by ID
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\Inventory\ByID $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\Inventory\ByID $params): \CommercetoolsSDK\DTOs\InventoryEntry
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Inventory::class)->postByID($identifier, $params);
    }
}
