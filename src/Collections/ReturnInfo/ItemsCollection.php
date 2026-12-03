<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\ReturnInfo;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\ReturnItem> */
final class ItemsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\ReturnItem::class;
}
