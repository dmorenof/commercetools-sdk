<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Payment\Update;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Payment\UpdateAction> */
final class ActionsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Payment\UpdateAction::class;
}
