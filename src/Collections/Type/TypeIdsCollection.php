<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Type;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\Enums\Resource\TypeId> */
final class TypeIdsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\Enums\Resource\TypeId::class;
}
