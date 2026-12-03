<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\StagedQuotes;

final class KeyKey extends \CommercetoolsSDK\Client
{
    private const array DELETE = [
        'method' => 'DELETE',
        'path' => '/{projectKey}/staged-quotes/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_staged_quotes:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\StagedQuote',
        'querySerialization' => [
            'expand' => 'multi',
        ],
    ];

    /**
     * Delete StagedQuote by Key
     *
     * Deletes a StagedQuote in the Project.
     */
    public function delete(\CommercetoolsSDK\PathParams\ByProjectKey\StagedQuotes\KeyKey $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\StagedQuotes\KeyKey $params): \CommercetoolsSDK\DTOs\StagedQuote
    {
        /** @var \CommercetoolsSDK\DTOs\StagedQuote $result */
        $result = $this->executeArguments(self::operation(self::DELETE), path: $identifier, parameters: $params);
        return $result;
    }

    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/staged-quotes/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_staged_quotes:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\StagedQuote',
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
     * Get StagedQuote by Key
     *
     * Retrieves a StagedQuote with the provided `key`.
     */
    public function get(\CommercetoolsSDK\PathParams\ByProjectKey\StagedQuotes\KeyKey $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\StagedQuotes\KeyKey $params = null): \CommercetoolsSDK\DTOs\StagedQuote
    {
        /** @var \CommercetoolsSDK\DTOs\StagedQuote $result */
        $result = $this->executeArguments(self::operation(self::GET), path: $identifier, parameters: $params);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/staged-quotes/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_staged_quotes:{projectKey}',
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
     * Check if StagedQuote exists by Key
     *
     * Checks if a StagedQuote exists with the provided `key`. Returns a `200 OK` status if the StagedQuote exists, or a [Not Found](/api/errors#404-not-found) error otherwise.
     */
    public function head(\CommercetoolsSDK\PathParams\ByProjectKey\StagedQuotes\KeyKey $identifier): void
    {
        $this->executeArguments(self::operation(self::HEAD), path: $identifier);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/staged-quotes/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_staged_quotes:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\StagedQuote',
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
            'type' => '\\CommercetoolsSDK\\DTOs\\StagedQuoteUpdate',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update StagedQuote by Key
     *
     * Updates a StagedQuote in the Project using one or more [update actions](/api/projects/staged-quotes#update-actions).
     */
    public function post(\CommercetoolsSDK\PathParams\ByProjectKey\StagedQuotes\KeyKey $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\StagedQuotes\KeyKey $params): \CommercetoolsSDK\DTOs\StagedQuote
    {
        /** @var \CommercetoolsSDK\DTOs\StagedQuote $result */
        $result = $this->executeArguments(self::operation(self::POST), path: $identifier, parameters: $params);
        return $result;
    }
}
