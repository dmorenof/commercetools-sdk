<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\GraphQL\Response;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\GraphQL\Error> */
final class ErrorsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\GraphQL\Error::class;
}
