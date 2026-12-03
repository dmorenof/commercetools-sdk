<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Attribute;

final class NestedType extends \CommercetoolsSDK\DTOs\Attribute\Type
{
    public const array REQUIRED_FIELDS = [
        'name',
        'typeReference',
    ];

    public \CommercetoolsSDK\DTOs\Product\TypeReference $typeReference;
}
