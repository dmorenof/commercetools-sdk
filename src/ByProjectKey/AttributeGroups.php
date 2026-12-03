<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class AttributeGroups extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/attribute-groups [operationId: get.by.projectKey.attribute-groups] */
    /**
     * Query AttributeGroups
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\GetParams\ByProjectKey\AttributeGroups $params = null): \CommercetoolsSDK\DTOs\Attribute\GroupPagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AttributeGroups::class)->get($projectKey, $params);
    }

    /** HEAD /{projectKey}/attribute-groups [operationId: head.by.projectKey.attribute-groups] */
    /**
     * Check if AttributeGroup exists by Query Predicate
     *
     * Checks if one or more AttributeGroups exist for the provided query predicate. Returns `200` status if any AttributeGroups match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\HeadParams\ByProjectKey\AttributeGroups $params = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AttributeGroups::class)->head($projectKey, $params);
    }

    /** POST /{projectKey}/attribute-groups [operationId: post.by.projectKey.attribute-groups] */
    /**
     * Create AttributeGroup
     */
    public static function post(string $projectKey, \CommercetoolsSDK\PostParams\ByProjectKey\AttributeGroups $params): \CommercetoolsSDK\DTOs\Attribute\Group
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AttributeGroups::class)->post($projectKey, $params);
    }

    /** DELETE /{projectKey}/attribute-groups/{ID} [operationId: delete.by.projectKey.attribute-groups.by.ID] */
    /**
     * Delete AttributeGroup by ID
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\AttributeGroups\ByID $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\AttributeGroups\ByID $params): \CommercetoolsSDK\DTOs\Attribute\Group
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AttributeGroups::class)->deleteByID($identifier, $params);
    }

    /** GET /{projectKey}/attribute-groups/{ID} [operationId: get.by.projectKey.attribute-groups.by.ID] */
    /**
     * Get AttributeGroup by ID
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\AttributeGroups\ByID $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\AttributeGroups\ByID $params = null): \CommercetoolsSDK\DTOs\Attribute\Group
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AttributeGroups::class)->getByID($identifier, $params);
    }

    /** HEAD /{projectKey}/attribute-groups/{ID} [operationId: head.by.projectKey.attribute-groups.by.ID] */
    /**
     * Check if AttributeGroup exists by ID
     *
     * Checks if an AttributeGroup exists with the provided `id`. Returns a `200` status if the AttributeGroup exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\AttributeGroups\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AttributeGroups::class)->headByID($identifier);
    }

    /** POST /{projectKey}/attribute-groups/{ID} [operationId: post.by.projectKey.attribute-groups.by.ID] */
    /**
     * Update AttributeGroup by ID
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\AttributeGroups\ByID $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\AttributeGroups\ByID $params): \CommercetoolsSDK\DTOs\Attribute\Group
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AttributeGroups::class)->postByID($identifier, $params);
    }
}
