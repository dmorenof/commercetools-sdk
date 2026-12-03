<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class RemoveStoreAction extends \CommercetoolsSDK\DTOs\Customer\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'store',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Store\ResourceIdentifier $store;
}
