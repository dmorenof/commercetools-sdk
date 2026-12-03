<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

final class BusinessUnitChangeParentUnitAction extends \CommercetoolsSDK\DTOs\My\BusinessUnitUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'parentUnit',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\BusinessUnit\ResourceIdentifier $parentUnit;
}
