<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Cart\DiscountValueFixedDraft;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\TypedMoneyDraft> */
final class MoneyCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\TypedMoneyDraft::class;
}
