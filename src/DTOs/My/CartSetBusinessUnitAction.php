<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

final class CartSetBusinessUnitAction extends \CommercetoolsSDK\DTOs\My\CartUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'businessUnit',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\BusinessUnit\ResourceIdentifier $businessUnit;
}
