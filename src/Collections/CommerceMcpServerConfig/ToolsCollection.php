<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\CommerceMcpServerConfig;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\Enums\McpServer\Tool> */
final class ToolsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\Enums\McpServer\Tool::class;
}
