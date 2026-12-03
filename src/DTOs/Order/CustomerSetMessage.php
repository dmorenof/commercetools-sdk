<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class CustomerSetMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Customer\Reference $customer;
    public \CommercetoolsSDK\DTOs\Customer\GroupReference $customerGroup;
    public \CommercetoolsSDK\DTOs\Customer\Reference $oldCustomer;
    public \CommercetoolsSDK\DTOs\Customer\GroupReference $oldCustomerGroup;
}
