<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Subscription;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\ChangeSubscription> */
final class ChangesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\ChangeSubscription::class;
}
