<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Attribute\Group;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Attribute\Reference> */
final class AttributesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Attribute\Reference::class;
}
