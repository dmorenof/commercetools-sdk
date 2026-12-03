<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Custom\LineItem;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Discounted\LineItemPriceForQuantity> */
final class PerQuantityCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Discounted\LineItemPriceForQuantity::class;
}
