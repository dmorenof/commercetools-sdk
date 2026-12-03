<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\BusinessUnits\ByBusinessUnitId;

final class Associates extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/business-units/{businessUnitId}/associates/{associateId} [operationId: get.by.projectKey.business-units.by.businessUnitId.associates.by.associateId] */
    /**
     * Get Associate in BusinessUnit by ID
     *
     * Retrieves roles and permissions of an Associate in a Business Unit.
     */
    public static function getByAssociateId(\CommercetoolsSDK\PathParams\ByProjectKey\BusinessUnits\ByBusinessUnitId\Associates\ByAssociateId $identifier): \CommercetoolsSDK\DTOs\BusinessUnit\Associate\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\BusinessUnits\ByBusinessUnitId\Associates::class)->getByAssociateId($identifier);
    }
}
