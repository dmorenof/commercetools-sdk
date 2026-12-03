<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Product\TypeDraft;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Attribute\DefinitionDraft> */
final class AttributesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Attribute\DefinitionDraft::class;
}
