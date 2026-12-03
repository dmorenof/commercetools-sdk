<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Cart\SetDirectDiscountsAction;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\DirectDiscount\Draft> */
final class DiscountsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\DirectDiscount\Draft::class;
}
