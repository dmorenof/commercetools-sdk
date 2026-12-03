<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Variant\BulkUpdate;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Variant\BulkUpdateItem> */
final class ItemsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Variant\BulkUpdateItem::class;
}
