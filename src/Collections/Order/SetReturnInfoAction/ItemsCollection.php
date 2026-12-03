<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Order\SetReturnInfoAction;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\ReturnInfoDraft> */
final class ItemsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\ReturnInfoDraft::class;
}
