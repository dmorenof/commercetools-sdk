<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey\BusinessUnits\ByBusinessUnitId;

final class Associates extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/in-store/key={storeKey}/business-units/{businessUnitId}/associates/{associateId} [operationId: get.by.projectKey.in-store.key={storeKey}.business-units.by.businessUnitId.associates.by.associateId] */
    /**
     * Get Associate in BusinessUnit in Store by ID
     *
     * Retrieves roles and permissions of an Associate in a Business Unit in a Store.
     */
    public static function getByAssociateId(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\BusinessUnits\ByBusinessUnitId\Associates\ByAssociateId $identifier): \CommercetoolsSDK\DTOs\BusinessUnit\Associate\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\BusinessUnits\ByBusinessUnitId\Associates::class)->getByAssociateId($identifier);
    }
}
