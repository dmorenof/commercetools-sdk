<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\ShoppingList;

/** @extends \SDKGenerator\Runtime\TypedArray<\CommercetoolsSDK\DTOs\ShoppingList\LineItem> */
final class LineItemsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\ShoppingList\LineItem::class;
}
