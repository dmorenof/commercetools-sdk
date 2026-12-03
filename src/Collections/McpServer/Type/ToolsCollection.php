<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\McpServer\Type;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\McpServer\TypeTool> */
final class ToolsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\McpServer\TypeTool::class;
}
