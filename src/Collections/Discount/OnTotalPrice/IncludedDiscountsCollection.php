<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Discount\OnTotalPrice;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Discounted\TotalPricePortion> */
final class IncludedDiscountsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Discounted\TotalPricePortion::class;
}
