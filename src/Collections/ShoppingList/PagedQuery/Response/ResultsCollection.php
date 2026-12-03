<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\ShoppingList\PagedQuery\Response;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\ShoppingList> */
final class ResultsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\ShoppingList::class;
}
