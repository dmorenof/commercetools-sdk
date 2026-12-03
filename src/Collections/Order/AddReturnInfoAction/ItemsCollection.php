<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Order\AddReturnInfoAction;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\ReturnItemDraft> */
final class ItemsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\ReturnItemDraft::class;
}
