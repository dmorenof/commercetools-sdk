<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Custom\ObjectPagedQuery\Response;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\CustomObject> */
final class ResultsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\CustomObject::class;
}
