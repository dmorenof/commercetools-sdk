<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\ShoppingList\TextLineItemsArray;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Text\LineItem> */
final class LineItemsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Text\LineItem::class;
}
