<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class McpServers extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/mcp-servers [operationId: get.by.projectKey.mcp-servers] */
    /**
     * Query MCP Servers
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\GetParams\ByProjectKey\McpServers $params = null): \CommercetoolsSDK\DTOs\McpServer\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\McpServers::class)->get($projectKey, $params);
    }

    /** POST /{projectKey}/mcp-servers [operationId: post.by.projectKey.mcp-servers] */
    /**
     * Create MCP Server
     *
     * Creates a new MCP Server for the Project.
     *
     * Specific Error Codes:
     * - [DuplicateField](ctp:api:type:DuplicateFieldError)
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\McpServer\Draft $payload): \CommercetoolsSDK\DTOs\McpServer
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\McpServers::class)->post($projectKey, $payload);
    }

    /** DELETE /{projectKey}/mcp-servers/{ID} [operationId: delete.by.projectKey.mcp-servers.by.ID] */
    /**
     * Delete MCP Server by ID
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\McpServers\ByID $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\McpServers\ByID $params): \CommercetoolsSDK\DTOs\McpServer
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\McpServers::class)->deleteByID($identifier, $params);
    }

    /** GET /{projectKey}/mcp-servers/{ID} [operationId: get.by.projectKey.mcp-servers.by.ID] */
    /**
     * Get MCP Server by ID
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\McpServers\ByID $identifier): \CommercetoolsSDK\DTOs\McpServer
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\McpServers::class)->getByID($identifier);
    }

    /** POST /{projectKey}/mcp-servers/{ID} [operationId: post.by.projectKey.mcp-servers.by.ID] */
    /**
     * Update MCP Server by ID
     *
     * Specific Error Codes:
     * - [InvalidOperation](ctp:api:type:InvalidOperationError)
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\McpServers\ByID $identifier, \CommercetoolsSDK\DTOs\McpServer\Update $payload): \CommercetoolsSDK\DTOs\McpServer
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\McpServers::class)->postByID($identifier, $payload);
    }
}
