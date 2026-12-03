<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\My\ShoppingListDraft;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\ShoppingList\LineItemDraft> */
final class LineItemsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\ShoppingList\LineItemDraft::class;
}
