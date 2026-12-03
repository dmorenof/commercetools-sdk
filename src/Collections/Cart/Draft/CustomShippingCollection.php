<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Cart\Draft;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Custom\ShippingDraft> */
final class CustomShippingCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Custom\ShippingDraft::class;
}
