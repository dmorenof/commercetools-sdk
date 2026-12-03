<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Extension;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Extension\Trigger> */
final class TriggersCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Extension\Trigger::class;
}
