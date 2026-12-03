<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Cart\Discount;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Reference> */
final class ReferencesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Reference::class;
}
