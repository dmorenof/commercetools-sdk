<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Product\AddVariantAction;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Price\Draft> */
final class PricesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Price\Draft::class;
}
