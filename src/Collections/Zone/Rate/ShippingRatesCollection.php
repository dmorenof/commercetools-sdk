<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Zone\Rate;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\ShippingRate> */
final class ShippingRatesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\ShippingRate::class;
}
