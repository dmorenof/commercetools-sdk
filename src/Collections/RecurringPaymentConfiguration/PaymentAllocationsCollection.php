<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\RecurringPaymentConfiguration;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\RecurringPaymentAllocation> */
final class PaymentAllocationsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\RecurringPaymentAllocation::class;
}
