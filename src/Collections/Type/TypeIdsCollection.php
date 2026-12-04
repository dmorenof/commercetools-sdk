<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Type;

/** @extends \SDKGenerator\Runtime\TypedArray<\CommercetoolsSDK\Enums\Resource\TypeId> */
final class TypeIdsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\Enums\Resource\TypeId::class;
}
