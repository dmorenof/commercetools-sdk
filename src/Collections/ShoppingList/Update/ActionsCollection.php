<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\ShoppingList\Update;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\ShoppingList\UpdateAction> */
final class ActionsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\ShoppingList\UpdateAction::class;
}
