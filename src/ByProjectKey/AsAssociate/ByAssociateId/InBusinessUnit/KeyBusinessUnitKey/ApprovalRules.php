<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey;

final class ApprovalRules extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/approval-rules [operationId: get.by.projectKey.as-associate.by.associateId.in-business-unit.key={businessUnitKey}.approval-rules] */
    /**
     * Query ApprovalRules in BusinessUnit
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules $params = null): \CommercetoolsSDK\DTOs\Approval\RulePagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules::class)->get($identifier, $params);
    }

    /** POST /{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/approval-rules [operationId: post.by.projectKey.as-associate.by.associateId.in-business-unit.key={businessUnitKey}.approval-rules] */
    /**
     * Create ApprovalRule in BusinessUnit
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules $params): \CommercetoolsSDK\DTOs\Approval\Rule
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules::class)->post($identifier, $params);
    }

    /** GET /{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/approval-rules/{ID} [operationId: get.by.projectKey.as-associate.by.associateId.in-business-unit.key={businessUnitKey}.approval-rules.by.ID] */
    /**
     * Get ApprovalRule in BusinessUnit by ID
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules\ByID $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules\ByID $params = null): \CommercetoolsSDK\DTOs\Approval\Rule
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules::class)->getByID($identifier, $params);
    }

    /** POST /{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/approval-rules/{ID} [operationId: post.by.projectKey.as-associate.by.associateId.in-business-unit.key={businessUnitKey}.approval-rules.by.ID] */
    /**
     * Update ApprovalRule in BusinessUnit by ID
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules\ByID $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules\ByID $params): \CommercetoolsSDK\DTOs\Approval\Rule
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules::class)->postByID($identifier, $params);
    }
}
