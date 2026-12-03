<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Cart\DiscountValueAbsoluteDraft;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Money> */
final class MoneyCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Money::class;
}
