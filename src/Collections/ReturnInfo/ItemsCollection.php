<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\ReturnInfo;

/** @extends \SDKGenerator\Runtime\TypedArray<\CommercetoolsSDK\DTOs\ReturnItem> */
final class ItemsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\ReturnItem::class;
}
