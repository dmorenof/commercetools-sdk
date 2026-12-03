<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\ShippingRate;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\ShippingRatePriceTier> */
final class TiersCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\ShippingRatePriceTier::class;
}
