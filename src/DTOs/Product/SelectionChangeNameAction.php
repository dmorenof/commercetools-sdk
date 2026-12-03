<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SelectionChangeNameAction extends \CommercetoolsSDK\DTOs\Product\SelectionUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'name',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\LocalizedString $name;
}
