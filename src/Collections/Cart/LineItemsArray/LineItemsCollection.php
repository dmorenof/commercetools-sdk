<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Cart\LineItemsArray;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\LineItem> */
final class LineItemsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\LineItem::class;
}
