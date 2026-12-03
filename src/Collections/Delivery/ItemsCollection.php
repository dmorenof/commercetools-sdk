<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Delivery;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Delivery\Item> */
final class ItemsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Delivery\Item::class;
}
