<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\BusinessUnits\KeyKey;

final class Associates extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/business-units/key={key}/associates/{associateId} [operationId: get.by.projectKey.business-units.key={key}.associates.by.associateId] */
    /**
     * Get Associate in BusinessUnit by Key
     *
     * Retrieves roles and permissions of an Associate in a Business Unit.
     */
    public static function getByAssociateId(\CommercetoolsSDK\PathParams\ByProjectKey\BusinessUnits\KeyKey\Associates\ByAssociateId $identifier): \CommercetoolsSDK\DTOs\BusinessUnit\Associate\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\BusinessUnits\KeyKey\Associates::class)->getByAssociateId($identifier);
    }
}
