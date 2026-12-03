<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey;

final class Quotes extends \CommercetoolsSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/in-store/key={storeKey}/quotes',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_quotes:{projectKey}',
                    'view_quotes:{projectKey}:{storeKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Quote\\PagedQuery\\Response',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
        'querySerialization' => [
            '/^var[.][a-zA-Z0-9]+$/' => 'multi',
            'expand' => 'multi',
            'sort' => 'multi',
            'where' => 'multi',
        ],
    ];

    /**
     * Query Quotes in Store
     *
     * Retrieves Quotes in a [Store](ctp:api:type:Store).
     */
    public function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Quotes $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\InStore\KeyStoreKey\Quotes $params = null): \CommercetoolsSDK\DTOs\Quote\PagedQuery\Response
    {
        /** @var \CommercetoolsSDK\DTOs\Quote\PagedQuery\Response $result */
        $result = $this->executeArguments(self::operation(self::GET), path: $identifier, parameters: $params);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/in-store/key={storeKey}/quotes',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_quotes:{projectKey}',
                    'view_quotes:{projectKey}:{storeKey}',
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
        'querySerialization' => [
            'where' => 'multi',
        ],
    ];

    /**
     * Check if Quote exists in Store by Query Predicate
     *
     * Checks if one or more Quotes exist for the provided query predicate in a [Store](ctp:api:type:Store). Returns a `200` status if any Quotes match the query predicate, or a `404` status otherwise.
     */
    public function head(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Quotes $identifier, ?\CommercetoolsSDK\HeadParams\ByProjectKey\InStore\KeyStoreKey\Quotes $params = null): void
    {
        $this->executeArguments(self::operation(self::HEAD), path: $identifier, parameters: $params);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/in-store/key={storeKey}/quotes',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_quotes:{projectKey}',
                    'manage_quotes:{projectKey}:{storeKey}',
                ],
            ],
        ],
        'success' => [
            201,
        ],
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Quote',
        'responseHeaders' => [
            201 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
        'querySerialization' => [
            'expand' => 'multi',
        ],
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\Quote\\Draft',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Create Quote in Store
     *
     * Creates a Quote in a [Store](ctp:api:type:Store).
     */
    public function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Quotes $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\InStore\KeyStoreKey\Quotes $params): \CommercetoolsSDK\DTOs\Quote
    {
        /** @var \CommercetoolsSDK\DTOs\Quote $result */
        $result = $this->executeArguments(self::operation(self::POST), path: $identifier, parameters: $params);
        return $result;
    }

    private const array DELETE_BY_ID = [
        'method' => 'DELETE',
        'path' => '/{projectKey}/in-store/key={storeKey}/quotes/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_quotes:{projectKey}',
                    'manage_quotes:{projectKey}:{storeKey}',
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
     * Delete Quote in Store by ID
     *
     * Deletes a Quote in a [Store](ctp:api:type:Store).
     */
    public function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Quotes\ByID $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\InStore\KeyStoreKey\Quotes\ByID $params): \CommercetoolsSDK\DTOs\Quote
    {
        /** @var \CommercetoolsSDK\DTOs\Quote $result */
        $result = $this->executeArguments(self::operation(self::DELETE_BY_ID), path: $identifier, parameters: $params);
        return $result;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/{projectKey}/in-store/key={storeKey}/quotes/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_quotes:{projectKey}',
                    'view_quotes:{projectKey}:{storeKey}',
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
     * Get Quote in Store by ID
     *
     * Retrieves a Quote with the provided `id` in a [Store](ctp:api:type:Store).
     */
    public function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Quotes\ByID $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\InStore\KeyStoreKey\Quotes\ByID $params = null): \CommercetoolsSDK\DTOs\Quote
    {
        /** @var \CommercetoolsSDK\DTOs\Quote $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_ID), path: $identifier, parameters: $params);
        return $result;
    }

    private const array HEAD_BY_ID = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/in-store/key={storeKey}/quotes/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_quotes:{projectKey}',
                    'view_quotes:{projectKey}:{storeKey}',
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
     * Check if Quote exists in Store by ID
     *
     * Checks if a Quote exists with the provided `id` in a [Store](ctp:api:type:Store). Returns a `200` status if the Quote exists, or a `404` status otherwise.
     */
    public function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Quotes\ByID $identifier): void
    {
        $this->executeArguments(self::operation(self::HEAD_BY_ID), path: $identifier);
        return;
    }

    private const array POST_BY_ID = [
        'method' => 'POST',
        'path' => '/{projectKey}/in-store/key={storeKey}/quotes/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_quotes:{projectKey}',
                    'manage_quotes:{projectKey}:{storeKey}',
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
     * Update Quote in Store by ID
     *
     * Updates a Quote in a [Store](ctp:api:type:Store).
     */
    public function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Quotes\ByID $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\InStore\KeyStoreKey\Quotes\ByID $params): \CommercetoolsSDK\DTOs\Quote
    {
        /** @var \CommercetoolsSDK\DTOs\Quote $result */
        $result = $this->executeArguments(self::operation(self::POST_BY_ID), path: $identifier, parameters: $params);
        return $result;
    }
}
