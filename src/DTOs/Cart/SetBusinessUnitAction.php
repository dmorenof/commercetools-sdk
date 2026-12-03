<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class SetBusinessUnitAction extends \CommercetoolsSDK\DTOs\Cart\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'businessUnit',
    ];

    public \CommercetoolsSDK\DTOs\BusinessUnit\ResourceIdentifier $businessUnit;
}
