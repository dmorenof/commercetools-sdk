<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Cart\Draft;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\ShippingDraft> */
final class ShippingCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\ShippingDraft::class;
}
