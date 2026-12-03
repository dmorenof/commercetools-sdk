<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\GraphQL\Error;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\GraphQL\ErrorLocation> */
final class LocationsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\GraphQL\ErrorLocation::class;
}
