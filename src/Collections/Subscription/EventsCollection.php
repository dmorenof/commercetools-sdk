<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Subscription;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Event\Subscription> */
final class EventsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Event\Subscription::class;
}
