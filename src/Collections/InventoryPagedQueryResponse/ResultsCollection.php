<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\InventoryPagedQueryResponse;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\InventoryEntry> */
final class ResultsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\InventoryEntry::class;
}
