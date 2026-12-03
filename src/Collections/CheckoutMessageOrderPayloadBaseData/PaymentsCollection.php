<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\CheckoutMessageOrderPayloadBaseData;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Payment\Reference> */
final class PaymentsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Payment\Reference::class;
}
