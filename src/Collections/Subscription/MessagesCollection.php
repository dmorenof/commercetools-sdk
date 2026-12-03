<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Subscription;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Message\Subscription> */
final class MessagesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Message\Subscription::class;
}
