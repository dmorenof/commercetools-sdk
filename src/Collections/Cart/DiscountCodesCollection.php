<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Cart;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Discount\CodeInfo> */
final class DiscountCodesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Discount\CodeInfo::class;
}
