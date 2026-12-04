<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Approval\Rule;

/** @extends \SDKGenerator\Runtime\TypedArray<\CommercetoolsSDK\DTOs\Rule\Requester> */
final class RequestersCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Rule\Requester::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}
