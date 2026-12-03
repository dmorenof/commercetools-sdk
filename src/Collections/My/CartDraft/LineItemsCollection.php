<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\My\CartDraft;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\My\LineItemDraft> */
final class LineItemsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\My\LineItemDraft::class;
}
