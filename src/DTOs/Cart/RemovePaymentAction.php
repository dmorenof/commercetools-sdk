<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class RemovePaymentAction extends \CommercetoolsSDK\DTOs\Cart\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'payment',
    ];

    public \CommercetoolsSDK\DTOs\Payment\ResourceIdentifier $payment;
}
