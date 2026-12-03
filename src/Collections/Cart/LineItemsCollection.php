<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Cart;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Custom\LineItem> */
final class LineItemsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Custom\LineItem::class;
}
