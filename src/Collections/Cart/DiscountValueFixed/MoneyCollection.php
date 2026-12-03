<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Cart\DiscountValueFixed;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\TypedMoney> */
final class MoneyCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\TypedMoney::class;
}
