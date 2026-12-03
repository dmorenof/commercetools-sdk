<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\McpServer\Update;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\McpServer\UpdateAction> */
final class ActionsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\McpServer\UpdateAction::class;
}
