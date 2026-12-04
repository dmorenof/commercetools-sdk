<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\McpServer;

/**
 * Base type for MCP Server update actions. The `action` discriminator identifies the concrete update action to perform.
 */
class UpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'McpServerAddToolAction' => 'CommercetoolsSDK\\DTOs\\McpServer\\AddToolAction',
        'McpServerAddToolCustomizationAction' => 'CommercetoolsSDK\\DTOs\\McpServer\\AddToolCustomizationAction',
        'McpServerRemoveToolAction' => 'CommercetoolsSDK\\DTOs\\McpServer\\RemoveToolAction',
        'McpServerRemoveToolCustomizationAction' => 'CommercetoolsSDK\\DTOs\\McpServer\\RemoveToolCustomizationAction',
        'McpServerSetAuthenticationModeAction' => 'CommercetoolsSDK\\DTOs\\McpServer\\SetAuthenticationModeAction',
        'McpServerSetDescriptionAction' => 'CommercetoolsSDK\\DTOs\\McpServer\\SetDescriptionAction',
        'McpServerSetJsonOutputFilteringAction' => 'CommercetoolsSDK\\DTOs\\McpServer\\SetJsonOutputFilteringAction',
        'McpServerSetNameAction' => 'CommercetoolsSDK\\DTOs\\McpServer\\SetNameAction',
        'McpServerSetStateAction' => 'CommercetoolsSDK\\DTOs\\McpServer\\SetStateAction',
        'McpServerSetToolCustomizationsAction' => 'CommercetoolsSDK\\DTOs\\McpServer\\SetToolCustomizationsAction',
        'McpServerSetToolOutputFormattingAction' => 'CommercetoolsSDK\\DTOs\\McpServer\\SetToolOutputFormattingAction',
        'McpServerSetToolsAction' => 'CommercetoolsSDK\\DTOs\\McpServer\\SetToolsAction',
        'addTool' => 'CommercetoolsSDK\\DTOs\\McpServer\\AddToolAction',
        'addToolCustomization' => 'CommercetoolsSDK\\DTOs\\McpServer\\AddToolCustomizationAction',
        'removeTool' => 'CommercetoolsSDK\\DTOs\\McpServer\\RemoveToolAction',
        'removeToolCustomization' => 'CommercetoolsSDK\\DTOs\\McpServer\\RemoveToolCustomizationAction',
        'setAuthenticationMode' => 'CommercetoolsSDK\\DTOs\\McpServer\\SetAuthenticationModeAction',
        'setDescription' => 'CommercetoolsSDK\\DTOs\\McpServer\\SetDescriptionAction',
        'setJsonOutputFiltering' => 'CommercetoolsSDK\\DTOs\\McpServer\\SetJsonOutputFilteringAction',
        'setName' => 'CommercetoolsSDK\\DTOs\\McpServer\\SetNameAction',
        'setState' => 'CommercetoolsSDK\\DTOs\\McpServer\\SetStateAction',
        'setToolCustomizations' => 'CommercetoolsSDK\\DTOs\\McpServer\\SetToolCustomizationsAction',
        'setToolOutputFormatting' => 'CommercetoolsSDK\\DTOs\\McpServer\\SetToolOutputFormattingAction',
        'setTools' => 'CommercetoolsSDK\\DTOs\\McpServer\\SetToolsAction',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Identifies the update action to perform, such as `addTool`, `removeTool`, or `setTools`.
     */
    public string $action;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'action' => is_string($value) ? $this->action = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
