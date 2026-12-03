<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\Quotes;

final class KeyKey extends \CommercetoolsSDK\Client
{
    private const array DELETE = [
        'method' => 'DELETE',
        'path' => '/{projectKey}/quotes/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_quotes:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Quote',
        'querySerialization' => [
            'expand' => 'multi',
        ],
    ];

    /**
     * Delete Quote by Key
     *
     * Deletes a Quote in the Project.
     */
    public function delete(\CommercetoolsSDK\PathParams\ByProjectKey\Quotes\KeyKey $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\Quotes\KeyKey $params): \CommercetoolsSDK\DTOs\Quote
    {
        /** @var \CommercetoolsSDK\DTOs\Quote $result */
        $result = $this->executeArguments(self::operation(self::DELETE), path: $identifier, parameters: $params);
        return $result;
    }

    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/quotes/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_quotes:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Quote',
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
     * Get Quote by Key
     *
     * Retrieves a Quote with the provided `key`.
     */
    public function get(\CommercetoolsSDK\PathParams\ByProjectKey\Quotes\KeyKey $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\Quotes\KeyKey $params = null): \CommercetoolsSDK\DTOs\Quote
    {
        /** @var \CommercetoolsSDK\DTOs\Quote $result */
        $result = $this->executeArguments(self::operation(self::GET), path: $identifier, parameters: $params);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/quotes/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_quotes:{projectKey}',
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
     * Check if Quote exists by Key
     *
     * Checks if a Quote exists with the provided `key`. Returns a `200 OK` status if the Quote exists, or a [Not Found](/api/errors#404-not-found) error otherwise.
     */
    public function head(\CommercetoolsSDK\PathParams\ByProjectKey\Quotes\KeyKey $identifier): void
    {
        $this->executeArguments(self::operation(self::HEAD), path: $identifier);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/quotes/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_quotes:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Quote',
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
            'type' => '\\CommercetoolsSDK\\DTOs\\Quote\\Update',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update Quote by Key
     *
     * Updates a Quote in the Project using one or more [update actions](/api/projects/quotes#update-actions).
     */
    public function post(\CommercetoolsSDK\PathParams\ByProjectKey\Quotes\KeyKey $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\Quotes\KeyKey $params): \CommercetoolsSDK\DTOs\Quote
    {
        /** @var \CommercetoolsSDK\DTOs\Quote $result */
        $result = $this->executeArguments(self::operation(self::POST), path: $identifier, parameters: $params);
        return $result;
    }
}
