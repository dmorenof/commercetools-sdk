<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\Inventory;

final class KeyKey extends \CommercetoolsSDK\Client
{
    private const array DELETE = [
        'method' => 'DELETE',
        'path' => '/{projectKey}/inventory/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_products:{projectKey}',
                ],
            ],
        ],
        'errors' => [
            409 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
        ],
        'errorResponses' => [
            409 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\CommercetoolsSDK\\DTOs\\InventoryEntry',
        'querySerialization' => [
            'expand' => 'multi',
        ],
    ];

    /**
     * Delete InventoryEntry by Key
     *
     * Produces the [InventoryEntryDeleted](ctp:api:type:InventoryEntryDeletedMessage) Message.
     */
    public function delete(\CommercetoolsSDK\PathParams\ByProjectKey\Inventory\KeyKey $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\Inventory\KeyKey $params): \CommercetoolsSDK\DTOs\InventoryEntry
    {
        /** @var \CommercetoolsSDK\DTOs\InventoryEntry $result */
        $result = $this->executeArguments(self::operation(self::DELETE), path: $identifier, parameters: $params);
        return $result;
    }

    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/inventory/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_products:{projectKey}',
                ],
            ],
        ],
        'errors' => [
            400 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
            401 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
            403 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
            404 => null,
            500 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
            502 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
            503 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
        ],
        'errorResponses' => [
            400 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
            401 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
            403 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
            404 => [
                'type' => null,
                'schemaNullable' => false,
            ],
            500 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
            502 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
            503 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\CommercetoolsSDK\\DTOs\\InventoryEntry',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
        'querySerialization' => [
            'expand' => 'multi',
        ],
    ];

    /**
     * Get InventoryEntry by Key
     */
    public function get(\CommercetoolsSDK\PathParams\ByProjectKey\Inventory\KeyKey $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\Inventory\KeyKey $params = null): \CommercetoolsSDK\DTOs\InventoryEntry
    {
        /** @var \CommercetoolsSDK\DTOs\InventoryEntry $result */
        $result = $this->executeArguments(self::operation(self::GET), path: $identifier, parameters: $params);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/inventory/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_products:{projectKey}',
                ],
            ],
        ],
        'errors' => [
            404 => null,
        ],
        'errorResponses' => [
            404 => [
                'type' => null,
                'schemaNullable' => false,
            ],
        ],
    ];

    /**
     * Check if InventoryEntry exists by Key
     *
     * Checks if an InventoryEntry exists with the provided `key`. Returns a `200` status if the InventoryEntry exists, or a `404` status otherwise.
     */
    public function head(\CommercetoolsSDK\PathParams\ByProjectKey\Inventory\KeyKey $identifier): void
    {
        $this->executeArguments(self::operation(self::HEAD), path: $identifier);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/inventory/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_products:{projectKey}',
                ],
            ],
        ],
        'errors' => [
            409 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
        ],
        'errorResponses' => [
            409 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\CommercetoolsSDK\\DTOs\\InventoryEntry',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
        'querySerialization' => [
            'expand' => 'multi',
        ],
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\InventoryEntry\\Update',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update InventoryEntry by Key
     */
    public function post(\CommercetoolsSDK\PathParams\ByProjectKey\Inventory\KeyKey $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\Inventory\KeyKey $params): \CommercetoolsSDK\DTOs\InventoryEntry
    {
        /** @var \CommercetoolsSDK\DTOs\InventoryEntry $result */
        $result = $this->executeArguments(self::operation(self::POST), path: $identifier, parameters: $params);
        return $result;
    }
}
