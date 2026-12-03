<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\ShoppingList;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\ShoppingList\LineItem> */
final class LineItemsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\ShoppingList\LineItem::class;
}
