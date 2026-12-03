<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Extension\BadResponseError;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Extension\Error> */
final class ExtensionErrorsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Extension\Error::class;
}
