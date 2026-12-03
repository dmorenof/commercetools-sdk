<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class DiscountSetDescriptionAction extends \CommercetoolsSDK\DTOs\Product\DiscountUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\LocalizedString $description;
}
