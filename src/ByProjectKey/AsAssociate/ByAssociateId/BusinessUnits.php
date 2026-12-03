<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\AsAssociate\ByAssociateId;

final class BusinessUnits extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/as-associate/{associateId}/business-units [operationId: get.by.projectKey.as-associate.by.associateId.business-units] */
    /**
     * Query BusinessUnits as Associate
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits $params = null): \CommercetoolsSDK\DTOs\BusinessUnit\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits::class)->get($identifier, $params);
    }

    /** HEAD /{projectKey}/as-associate/{associateId}/business-units [operationId: head.by.projectKey.as-associate.by.associateId.business-units] */
    /**
     * Check if BusinessUnit exists by Query Predicate as Associate
     *
     * Checks if one or more BusinessUnits exist for the provided query predicate. Returns a `200` status if any BusinessUnits match the query predicate, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits $identifier, ?\CommercetoolsSDK\HeadParams\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits $params = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits::class)->head($identifier, $params);
    }

    /** POST /{projectKey}/as-associate/{associateId}/business-units [operationId: post.by.projectKey.as-associate.by.associateId.business-units] */
    /**
     * Create BusinessUnit as Associate
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits $params): \CommercetoolsSDK\DTOs\BusinessUnit
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits::class)->post($identifier, $params);
    }

    /** GET /{projectKey}/as-associate/{associateId}/business-units/{ID} [operationId: get.by.projectKey.as-associate.by.associateId.business-units.by.ID] */
    /**
     * Get BusinessUnit by ID as Associate
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits\ByID $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits\ByID $params = null): \CommercetoolsSDK\DTOs\BusinessUnit
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits::class)->getByID($identifier, $params);
    }

    /** HEAD /{projectKey}/as-associate/{associateId}/business-units/{ID} [operationId: head.by.projectKey.as-associate.by.associateId.business-units.by.ID] */
    /**
     * Check if BusinessUnit exists by ID as Associate
     *
     * Checks if a BusinessUnit exists with the provided `id`. Returns a `200` status if the BusinessUnit exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits::class)->headByID($identifier);
    }

    /** POST /{projectKey}/as-associate/{associateId}/business-units/{ID} [operationId: post.by.projectKey.as-associate.by.associateId.business-units.by.ID] */
    /**
     * Update BusinessUnit by ID as Associate
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits\ByID $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits\ByID $params): \CommercetoolsSDK\DTOs\BusinessUnit
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits::class)->postByID($identifier, $params);
    }
}
