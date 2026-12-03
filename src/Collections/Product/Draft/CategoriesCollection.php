<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Product\Draft;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Category\ResourceIdentifier> */
final class CategoriesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Category\ResourceIdentifier::class;
}
