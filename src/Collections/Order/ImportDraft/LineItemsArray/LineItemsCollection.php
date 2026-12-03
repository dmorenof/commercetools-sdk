<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Order\ImportDraft\LineItemsArray;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\LineItem\ImportDraft> */
final class LineItemsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\LineItem\ImportDraft::class;
}
