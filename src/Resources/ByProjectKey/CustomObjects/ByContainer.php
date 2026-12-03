<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\CustomObjects;

final class ByContainer extends \CommercetoolsSDK\Client
{
    private const array DELETE_BY_KEY = [
        'method' => 'DELETE',
        'path' => '/{projectKey}/custom-objects/{container}/{key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_products:{projectKey}',
                    'manage_orders:{projectKey}',
                    'manage_customers:{projectKey}',
                    'manage_key_value_documents:{projectKey}',
                ],
            ],
        ],
        'errors' => [
            400 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
            401 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
            403 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
            404 => null,
            409 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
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
            409 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\CustomObject',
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
     * Delete CustomObject by Container and Key
     */
    public function deleteByKey(\CommercetoolsSDK\PathParams\ByProjectKey\CustomObjects\ByContainer\ByKey $identifier, ?\CommercetoolsSDK\DeleteParams\ByProjectKey\CustomObjects\ByContainer\ByKey $params = null): \CommercetoolsSDK\DTOs\CustomObject
    {
        /** @var \CommercetoolsSDK\DTOs\CustomObject $result */
        $result = $this->executeArguments(self::operation(self::DELETE_BY_KEY), path: $identifier, parameters: $params);
        return $result;
    }

    private const array GET_BY_KEY = [
        'method' => 'GET',
        'path' => '/{projectKey}/custom-objects/{container}/{key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_products:{projectKey}',
                    'view_orders:{projectKey}',
                    'view_customers:{projectKey}',
                    'view_key_value_documents:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\CustomObject',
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
     * Get CustomObject by Container and Key
     */
    public function getByKey(\CommercetoolsSDK\PathParams\ByProjectKey\CustomObjects\ByContainer\ByKey $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\CustomObjects\ByContainer\ByKey $params = null): \CommercetoolsSDK\DTOs\CustomObject
    {
        /** @var \CommercetoolsSDK\DTOs\CustomObject $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_KEY), path: $identifier, parameters: $params);
        return $result;
    }
}
