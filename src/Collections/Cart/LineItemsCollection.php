<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Cart;

/** @extends \SDKGenerator\Runtime\TypedArray<\CommercetoolsSDK\DTOs\Custom\LineItem> */
final class LineItemsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Custom\LineItem::class;
}
