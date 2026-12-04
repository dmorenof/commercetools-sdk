<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class CommerceMcpServerConfigDraft extends \CommercetoolsSDK\DTOs\McpServer\ConfigDraft
{
    public const array REQUIRED_FIELDS = [
        'majorVersion',
        'tools',
        'type',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\McpServer\JsonOutputFiltering $jsonOutputFiltering;
    /**
     * Major version of this MCP Server type. Supported versions are `v1` (deprecated) and `v4`.
     */
    public \CommercetoolsSDK\Enums\CommerceMcpServerConfigDraft\MajorVersionEnum $majorVersion;
    /**
     * Per-tool customizations applied at `tools/list` and `tools/call` time, such as overriding a tool's description or constraining its parameters.
     */
    public \CommercetoolsSDK\Collections\CommerceMcpServerConfig\ToolCustomizationsCollection $toolCustomizations;
    public \CommercetoolsSDK\Enums\McpServer\ToolOutputFormatting $toolOutputFormatting;
    /**
     * List of tools to enable for this MCP Server. Use `all` to enable all available tools, or specify individual tool names such as `read_products` or `create_orders`. To reduce the number of LLM turns and improve overall performance, it is advisable to expose only the tools that are necessary, or at least minimize the exposure of tools that are unlikely to be used.
     */
    public \CommercetoolsSDK\Collections\CommerceMcpServerConfig\ToolsCollection $tools;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'jsonOutputFiltering' => $value instanceof \stdClass ? $this->jsonOutputFiltering = new \CommercetoolsSDK\DTOs\McpServer\JsonOutputFiltering($value) : parent::assignMember($name, $value),
            'majorVersion' => is_string($value) ? $this->majorVersion = \CommercetoolsSDK\Enums\CommerceMcpServerConfigDraft\MajorVersionEnum::from($value) : parent::assignMember($name, $value),
            'toolCustomizations' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->toolCustomizations = new \CommercetoolsSDK\Collections\CommerceMcpServerConfig\ToolCustomizationsCollection(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\ToolCustomization::class)) : parent::assignMember($name, $value),
            'toolOutputFormatting' => is_string($value) ? $this->toolOutputFormatting = \CommercetoolsSDK\Enums\McpServer\ToolOutputFormatting::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
