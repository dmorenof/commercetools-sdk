<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Order\ImportDraft;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Custom\LineItemImportDraft> */
final class LineItemsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Custom\LineItemImportDraft::class;
}
