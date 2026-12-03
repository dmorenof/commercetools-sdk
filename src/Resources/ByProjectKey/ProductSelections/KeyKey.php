<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\ProductSelections;

final class KeyKey extends \CommercetoolsSDK\Client
{
    private const array DELETE = [
        'method' => 'DELETE',
        'path' => '/{projectKey}/product-selections/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_product_selections:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Product\\Selection',
        'querySerialization' => [
            'expand' => 'multi',
        ],
    ];

    /**
     * Delete ProductSelection by Key
     *
     * Deletion will only succeed if the Product Selection is not assigned to any [Store](ctp:api:type:Store).
     */
    public function delete(\CommercetoolsSDK\PathParams\ByProjectKey\ProductSelections\KeyKey $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\ProductSelections\KeyKey $params): \CommercetoolsSDK\DTOs\Product\Selection
    {
        /** @var \CommercetoolsSDK\DTOs\Product\Selection $result */
        $result = $this->executeArguments(self::operation(self::DELETE), path: $identifier, parameters: $params);
        return $result;
    }

    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/product-selections/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_product_selections:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Product\\Selection',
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
     * Get ProductSelection by Key
     */
    public function get(\CommercetoolsSDK\PathParams\ByProjectKey\ProductSelections\KeyKey $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\ProductSelections\KeyKey $params = null): \CommercetoolsSDK\DTOs\Product\Selection
    {
        /** @var \CommercetoolsSDK\DTOs\Product\Selection $result */
        $result = $this->executeArguments(self::operation(self::GET), path: $identifier, parameters: $params);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/product-selections/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_product_selections:{projectKey}',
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
     * Check if ProductSelection exists by Key
     *
     * Checks if a ProductSelection exists with the provided `key`. Returns a `200` status if the ProductSelection exists, or a `404` status otherwise.
     */
    public function head(\CommercetoolsSDK\PathParams\ByProjectKey\ProductSelections\KeyKey $identifier): void
    {
        $this->executeArguments(self::operation(self::HEAD), path: $identifier);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/product-selections/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_product_selections:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Product\\Selection',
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
            'type' => '\\CommercetoolsSDK\\DTOs\\Product\\SelectionUpdate',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update ProductSelection by Key
     */
    public function post(\CommercetoolsSDK\PathParams\ByProjectKey\ProductSelections\KeyKey $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\ProductSelections\KeyKey $params): \CommercetoolsSDK\DTOs\Product\Selection
    {
        /** @var \CommercetoolsSDK\DTOs\Product\Selection $result */
        $result = $this->executeArguments(self::operation(self::POST), path: $identifier, parameters: $params);
        return $result;
    }
}
