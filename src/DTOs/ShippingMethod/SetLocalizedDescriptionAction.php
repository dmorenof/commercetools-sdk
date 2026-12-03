<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\ShippingMethod;

final class SetLocalizedDescriptionAction extends \CommercetoolsSDK\DTOs\ShippingMethod\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\LocalizedString $localizedDescription;
}
