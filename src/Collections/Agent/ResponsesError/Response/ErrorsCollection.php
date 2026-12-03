<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Agent\ResponsesError\Response;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\ErrorObject> */
final class ErrorsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\ErrorObject::class;
}
