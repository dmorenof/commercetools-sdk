<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Extension\Trigger;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\Enums\Extension\Action> */
final class ActionsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\Enums\Extension\Action::class;
}
