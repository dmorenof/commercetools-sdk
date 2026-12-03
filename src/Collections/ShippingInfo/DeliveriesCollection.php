<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\ShippingInfo;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Delivery> */
final class DeliveriesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Delivery::class;
}
