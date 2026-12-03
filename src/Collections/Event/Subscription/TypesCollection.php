<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Event\Subscription;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\Enums\Event\Type> */
final class TypesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\Enums\Event\Type::class;
}
