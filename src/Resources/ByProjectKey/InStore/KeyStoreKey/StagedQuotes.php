<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey;

final class StagedQuotes extends \CommercetoolsSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/in-store/key={storeKey}/staged-quotes',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_staged_quotes:{projectKey}',
                    'view_staged_quotes:{projectKey}:{storeKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\StagedQuotePagedQueryResponse',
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
     * Query StagedQuotes in Store
     *
     * Retrieves StagedQuotes in a [Store](ctp:api:type:Store).
     */
    public function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\StagedQuotes $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\InStore\KeyStoreKey\StagedQuotes $params = null): \CommercetoolsSDK\DTOs\StagedQuotePagedQueryResponse
    {
        /** @var \CommercetoolsSDK\DTOs\StagedQuotePagedQueryResponse $result */
        $result = $this->executeArguments(self::operation(self::GET), path: $identifier, parameters: $params);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/in-store/key={storeKey}/staged-quotes',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_staged_quotes:{projectKey}',
                    'view_staged_quotes:{projectKey}:{storeKey}',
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
     * Check if StagedQuote exists in Store by Query Predicate
     *
     * Checks if one or more StagedQuotes exist for the provided query predicate in a [Store](ctp:api:type:Store). Returns a `200` status if any StagedQuotes match the query predicate, or a `404` status otherwise.
     */
    public function head(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\StagedQuotes $identifier, ?\CommercetoolsSDK\HeadParams\ByProjectKey\InStore\KeyStoreKey\StagedQuotes $params = null): void
    {
        $this->executeArguments(self::operation(self::HEAD), path: $identifier, parameters: $params);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/in-store/key={storeKey}/staged-quotes',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_staged_quotes:{projectKey}',
                    'manage_staged_quotes:{projectKey}:{storeKey}',
                ],
            ],
        ],
        'success' => [
            201,
        ],
        'responseType' => '\\CommercetoolsSDK\\DTOs\\StagedQuote',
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
            'type' => '\\CommercetoolsSDK\\DTOs\\StagedQuoteDraft',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Create StagedQuote in Store
     *
     * Creates a StagedQuote in a [Store](ctp:api:type:Store).
     *
     * - [InvalidOperation](ctp:api:type:InvalidOperationError) is returned in several cases, including the following:
     *     - The referenced Shipping Method is not active.
     *     - The referenced Shipping Method is scoped to a Store that differs from the Store referenced by the [Quote Request](ctp:api:type:QuoteRequest).
     *     - The referenced Shipping Method is scoped to a Store, but the [Quote Request](ctp:api:type:QuoteRequest) does not belong to a Store.
     */
    public function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\StagedQuotes $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\InStore\KeyStoreKey\StagedQuotes $params): \CommercetoolsSDK\DTOs\StagedQuote
    {
        /** @var \CommercetoolsSDK\DTOs\StagedQuote $result */
        $result = $this->executeArguments(self::operation(self::POST), path: $identifier, parameters: $params);
        return $result;
    }

    private const array DELETE_BY_ID = [
        'method' => 'DELETE',
        'path' => '/{projectKey}/in-store/key={storeKey}/staged-quotes/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_staged_quotes:{projectKey}',
                    'manage_staged_quotes:{projectKey}:{storeKey}',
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
     * Delete StagedQuote in Store by ID
     *
     * Deletes a StagedQuote in a [Store](ctp:api:type:Store).
     */
    public function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\ByID $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\ByID $params): \CommercetoolsSDK\DTOs\StagedQuote
    {
        /** @var \CommercetoolsSDK\DTOs\StagedQuote $result */
        $result = $this->executeArguments(self::operation(self::DELETE_BY_ID), path: $identifier, parameters: $params);
        return $result;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/{projectKey}/in-store/key={storeKey}/staged-quotes/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_staged_quotes:{projectKey}',
                    'view_staged_quotes:{projectKey}:{storeKey}',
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
     * Get StagedQuote in Store by ID
     *
     * Retrieves a StagedQuote with the provided `id` in a [Store](ctp:api:type:Store).
     */
    public function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\ByID $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\ByID $params = null): \CommercetoolsSDK\DTOs\StagedQuote
    {
        /** @var \CommercetoolsSDK\DTOs\StagedQuote $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_ID), path: $identifier, parameters: $params);
        return $result;
    }

    private const array HEAD_BY_ID = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/in-store/key={storeKey}/staged-quotes/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_staged_quotes:{projectKey}',
                    'view_staged_quotes:{projectKey}:{storeKey}',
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
     * Check if StagedQuote exists in Store by ID
     *
     * Checks if a StagedQuote exists with the provided `id` in a [Store](ctp:api:type:Store). Returns a `200` status if the StagedQuote exists, or a `404` status otherwise.
     */
    public function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\ByID $identifier): void
    {
        $this->executeArguments(self::operation(self::HEAD_BY_ID), path: $identifier);
        return;
    }

    private const array POST_BY_ID = [
        'method' => 'POST',
        'path' => '/{projectKey}/in-store/key={storeKey}/staged-quotes/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_staged_quotes:{projectKey}',
                    'manage_staged_quotes:{projectKey}:{storeKey}',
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
     * Update StagedQuote in Store by ID
     *
     * Updates a StagedQuote in a [Store](ctp:api:type:Store).
     */
    public function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\ByID $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\ByID $params): \CommercetoolsSDK\DTOs\StagedQuote
    {
        /** @var \CommercetoolsSDK\DTOs\StagedQuote $result */
        $result = $this->executeArguments(self::operation(self::POST_BY_ID), path: $identifier, parameters: $params);
        return $result;
    }
}
