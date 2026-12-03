<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Quote\RequestUpdate;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Quote\RequestUpdateAction> */
final class ActionsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Quote\RequestUpdateAction::class;
}
