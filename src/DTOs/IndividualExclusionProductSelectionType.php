<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class IndividualExclusionProductSelectionType extends \CommercetoolsSDK\DTOs\Product\SelectionType
{
    public const array REQUIRED_FIELDS = [
        'name',
        'type',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\LocalizedString $name;
}
