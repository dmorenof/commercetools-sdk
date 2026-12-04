<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Type;

/** @extends \SDKGenerator\Runtime\TypedArray<\CommercetoolsSDK\DTOs\Field\Definition> */
final class FieldDefinitionsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Field\Definition::class;
}
