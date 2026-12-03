<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\AttributeGroups;

final class KeyKey extends \CommercetoolsSDK\Client
{
    private const array DELETE = [
        'method' => 'DELETE',
        'path' => '/{projectKey}/attribute-groups/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_attribute_groups:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Attribute\\Group',
        'querySerialization' => [
            'expand' => 'multi',
        ],
    ];

    /**
     * Delete AttributeGroup by Key
     */
    public function delete(\CommercetoolsSDK\PathParams\ByProjectKey\AttributeGroups\KeyKey $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\AttributeGroups\KeyKey $params): \CommercetoolsSDK\DTOs\Attribute\Group
    {
        /** @var \CommercetoolsSDK\DTOs\Attribute\Group $result */
        $result = $this->executeArguments(self::operation(self::DELETE), path: $identifier, parameters: $params);
        return $result;
    }

    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/attribute-groups/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_attribute_groups:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Attribute\\Group',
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
     * Get AttributeGroup by Key
     */
    public function get(\CommercetoolsSDK\PathParams\ByProjectKey\AttributeGroups\KeyKey $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\AttributeGroups\KeyKey $params = null): \CommercetoolsSDK\DTOs\Attribute\Group
    {
        /** @var \CommercetoolsSDK\DTOs\Attribute\Group $result */
        $result = $this->executeArguments(self::operation(self::GET), path: $identifier, parameters: $params);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/attribute-groups/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_attribute_groups:{projectKey}',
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
     * Check if AttributeGroup exists by Key
     *
     * Checks if an AttributeGroup exists with the provided `key`. Returns `200` status if the AttributeGroup exists, or a `404` status otherwise.
     */
    public function head(\CommercetoolsSDK\PathParams\ByProjectKey\AttributeGroups\KeyKey $identifier): void
    {
        $this->executeArguments(self::operation(self::HEAD), path: $identifier);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/attribute-groups/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_attribute_groups:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Attribute\\Group',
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
            'type' => '\\CommercetoolsSDK\\DTOs\\Attribute\\GroupUpdate',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update AttributeGroup by Key
     */
    public function post(\CommercetoolsSDK\PathParams\ByProjectKey\AttributeGroups\KeyKey $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\AttributeGroups\KeyKey $params): \CommercetoolsSDK\DTOs\Attribute\Group
    {
        /** @var \CommercetoolsSDK\DTOs\Attribute\Group $result */
        $result = $this->executeArguments(self::operation(self::POST), path: $identifier, parameters: $params);
        return $result;
    }
}
