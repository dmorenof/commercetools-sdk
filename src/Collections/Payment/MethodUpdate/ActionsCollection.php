<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Payment\MethodUpdate;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Payment\MethodUpdateAction> */
final class ActionsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Payment\MethodUpdateAction::class;
}
