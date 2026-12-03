<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Custom\LineItem;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\ItemState> */
final class StateCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\ItemState::class;
}
