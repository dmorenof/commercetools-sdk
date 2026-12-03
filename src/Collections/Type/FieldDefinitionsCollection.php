<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Type;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Field\Definition> */
final class FieldDefinitionsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Field\Definition::class;
}
