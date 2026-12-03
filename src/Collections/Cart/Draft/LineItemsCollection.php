<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Cart\Draft;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Custom\LineItemDraft> */
final class LineItemsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Custom\LineItemDraft::class;
}
