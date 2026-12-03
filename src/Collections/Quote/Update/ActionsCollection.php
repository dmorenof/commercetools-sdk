<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Quote\Update;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Quote\UpdateAction> */
final class ActionsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Quote\UpdateAction::class;
}
