<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Quote;

final class RequestChangeCustomerAction extends \CommercetoolsSDK\DTOs\Quote\RequestUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'customer',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Customer\ResourceIdentifier $customer;
}
