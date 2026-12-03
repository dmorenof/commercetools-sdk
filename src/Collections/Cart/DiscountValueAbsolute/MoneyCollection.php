<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Cart\DiscountValueAbsolute;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\CentPrecisionMoney> */
final class MoneyCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\CentPrecisionMoney::class;
}
