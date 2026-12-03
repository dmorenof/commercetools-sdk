<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Approval\Rule;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Rule\Requester> */
final class RequestersCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Rule\Requester::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}
