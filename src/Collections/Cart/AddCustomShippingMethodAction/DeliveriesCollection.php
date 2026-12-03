<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Cart\AddCustomShippingMethodAction;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Delivery\Draft> */
final class DeliveriesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Delivery\Draft::class;
}
