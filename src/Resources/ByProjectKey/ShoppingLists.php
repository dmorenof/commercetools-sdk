<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey;

final class ShoppingLists extends \CommercetoolsSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/shopping-lists',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_shopping_lists:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\ShoppingList\\PagedQuery\\Response',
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
     * Query ShoppingLists
     *
     * Retrieves ShoppingLists in the Project.
     */
    public function get(string $projectKey, ?\CommercetoolsSDK\GetParams\ByProjectKey\ShoppingLists $params = null): \CommercetoolsSDK\DTOs\ShoppingList\PagedQuery\Response
    {
        /** @var \CommercetoolsSDK\DTOs\ShoppingList\PagedQuery\Response $result */
        $result = $this->executeArguments(self::operation(self::GET), path: ['projectKey' => $projectKey], parameters: $params);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/shopping-lists',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_shopping_lists:{projectKey}',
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
     * Check if ShoppingList exists by Query Predicate
     *
     * Checks if one or more ShoppingLists exist for the provided query predicate. Returns a `200` status if any ShoppingLists match the query predicate, or a `404` status otherwise.
     */
    public function head(string $projectKey, ?\CommercetoolsSDK\HeadParams\ByProjectKey\ShoppingLists $params = null): void
    {
        $this->executeArguments(self::operation(self::HEAD), path: ['projectKey' => $projectKey], parameters: $params);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/shopping-lists',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_shopping_lists:{projectKey}',
                ],
            ],
        ],
        'success' => [
            201,
        ],
        'responseType' => '\\CommercetoolsSDK\\DTOs\\ShoppingList',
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
            'type' => '\\CommercetoolsSDK\\DTOs\\ShoppingList\\Draft',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Create ShoppingList
     *
     * Create a ShoppingList in the Project.
     */
    public function post(string $projectKey, \CommercetoolsSDK\PostParams\ByProjectKey\ShoppingLists $params): \CommercetoolsSDK\DTOs\ShoppingList
    {
        /** @var \CommercetoolsSDK\DTOs\ShoppingList $result */
        $result = $this->executeArguments(self::operation(self::POST), path: ['projectKey' => $projectKey], parameters: $params);
        return $result;
    }

    private const array DELETE_BY_ID = [
        'method' => 'DELETE',
        'path' => '/{projectKey}/shopping-lists/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_shopping_lists:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\ShoppingList',
        'querySerialization' => [
            'expand' => 'multi',
        ],
    ];

    /**
     * Delete ShoppingList by ID
     *
     * Deletes a ShoppingList in the Project.
     */
    public function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\ShoppingLists\ByID $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\ShoppingLists\ByID $params): \CommercetoolsSDK\DTOs\ShoppingList
    {
        /** @var \CommercetoolsSDK\DTOs\ShoppingList $result */
        $result = $this->executeArguments(self::operation(self::DELETE_BY_ID), path: $identifier, parameters: $params);
        return $result;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/{projectKey}/shopping-lists/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_shopping_lists:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\ShoppingList',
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
     * Get ShoppingList by ID
     *
     * Retrieves a ShoppingList with the provided `id`.
     */
    public function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\ShoppingLists\ByID $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\ShoppingLists\ByID $params = null): \CommercetoolsSDK\DTOs\ShoppingList
    {
        /** @var \CommercetoolsSDK\DTOs\ShoppingList $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_ID), path: $identifier, parameters: $params);
        return $result;
    }

    private const array HEAD_BY_ID = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/shopping-lists/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_shopping_lists:{projectKey}',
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
     * Check if ShoppingList exists by ID
     *
     * Checks if a ShoppingList exists with the provided `id`. Returns a `200` status if the ShoppingList exists, or a `404` status otherwise.
     */
    public function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\ShoppingLists\ByID $identifier): void
    {
        $this->executeArguments(self::operation(self::HEAD_BY_ID), path: $identifier);
        return;
    }

    private const array POST_BY_ID = [
        'method' => 'POST',
        'path' => '/{projectKey}/shopping-lists/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_shopping_lists:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\ShoppingList',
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
            'type' => '\\CommercetoolsSDK\\DTOs\\ShoppingList\\Update',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update ShoppingList by ID
     *
     * Updates a ShoppingList in the Project using one or more [update actions](/api/projects/shoppingLists#update-actions).
     */
    public function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\ShoppingLists\ByID $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\ShoppingLists\ByID $params): \CommercetoolsSDK\DTOs\ShoppingList
    {
        /** @var \CommercetoolsSDK\DTOs\ShoppingList $result */
        $result = $this->executeArguments(self::operation(self::POST_BY_ID), path: $identifier, parameters: $params);
        return $result;
    }
}
