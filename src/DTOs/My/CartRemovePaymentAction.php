<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

final class CartRemovePaymentAction extends \CommercetoolsSDK\DTOs\My\CartUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'payment',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Payment\ResourceIdentifier $payment;
}
