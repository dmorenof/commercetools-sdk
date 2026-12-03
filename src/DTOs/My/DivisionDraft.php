<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

final class DivisionDraft extends \CommercetoolsSDK\DTOs\My\BusinessUnitDraft
{
    public const array REQUIRED_FIELDS = [
        'key',
        'name',
        'parentUnit',
        'unitType',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    public \CommercetoolsSDK\DTOs\BusinessUnit\ResourceIdentifier $parentUnit;
}
