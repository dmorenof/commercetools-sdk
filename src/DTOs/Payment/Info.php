<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class Info extends \Dmorenof\SdkRuntime\DTO
{
    public const array REQUIRED_FIELDS = [
        'payments',
    ];

    /**
     * [References](ctp:api:type:Reference) to the Payments associated with the Order.
     */
    public \CommercetoolsSDK\Collections\CheckoutMessageOrderPayloadBaseData\PaymentsCollection $payments;
}
