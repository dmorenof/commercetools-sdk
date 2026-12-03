<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\RecurringPaymentConfigurationDraft;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Payment\AllocationDraft> */
final class PaymentAllocationsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Payment\AllocationDraft::class;
}
