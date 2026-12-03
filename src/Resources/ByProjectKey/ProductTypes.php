<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey;

final class ProductTypes extends \CommercetoolsSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/product-types',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_product_types:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Product\\TypePagedQuery\\Response',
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
     * Query ProductTypes
     */
    public function get(string $projectKey, ?\CommercetoolsSDK\GetParams\ByProjectKey\ProductTypes $params = null): \CommercetoolsSDK\DTOs\Product\TypePagedQuery\Response
    {
        /** @var \CommercetoolsSDK\DTOs\Product\TypePagedQuery\Response $result */
        $result = $this->executeArguments(self::operation(self::GET), path: ['projectKey' => $projectKey], parameters: $params);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/product-types',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_product_types:{projectKey}',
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
        'querySerialization' => [
            'where' => 'multi',
        ],
    ];

    /**
     * Check if ProductType exists by Query Predicate
     *
     * Checks if one or more ProductTypes exist for the provided query predicate. Returns a `200` status if any ProductTypes match the query predicate, or a `404` status otherwise.
     */
    public function head(string $projectKey, ?\CommercetoolsSDK\HeadParams\ByProjectKey\ProductTypes $params = null): void
    {
        $this->executeArguments(self::operation(self::HEAD), path: ['projectKey' => $projectKey], parameters: $params);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/product-types',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_product_types:{projectKey}',
                    'manage_products:{projectKey}',
                ],
            ],
        ],
        'success' => [
            201,
        ],
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Product\\Type',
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
            'type' => '\\CommercetoolsSDK\\DTOs\\Product\\TypeDraft',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Create ProductType
     */
    public function post(string $projectKey, \CommercetoolsSDK\PostParams\ByProjectKey\ProductTypes $params): \CommercetoolsSDK\DTOs\Product\Type
    {
        /** @var \CommercetoolsSDK\DTOs\Product\Type $result */
        $result = $this->executeArguments(self::operation(self::POST), path: ['projectKey' => $projectKey], parameters: $params);
        return $result;
    }

    private const array DELETE_BY_ID = [
        'method' => 'DELETE',
        'path' => '/{projectKey}/product-types/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_product_types:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Product\\Type',
        'querySerialization' => [
            'expand' => 'multi',
        ],
    ];

    /**
     * Delete ProductType by ID
     */
    public function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\ProductTypes\ByID $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\ProductTypes\ByID $params): \CommercetoolsSDK\DTOs\Product\Type
    {
        /** @var \CommercetoolsSDK\DTOs\Product\Type $result */
        $result = $this->executeArguments(self::operation(self::DELETE_BY_ID), path: $identifier, parameters: $params);
        return $result;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/{projectKey}/product-types/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_product_types:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Product\\Type',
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
     * Get ProductType by ID
     */
    public function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\ProductTypes\ByID $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\ProductTypes\ByID $params = null): \CommercetoolsSDK\DTOs\Product\Type
    {
        /** @var \CommercetoolsSDK\DTOs\Product\Type $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_ID), path: $identifier, parameters: $params);
        return $result;
    }

    private const array HEAD_BY_ID = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/product-types/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_product_types:{projectKey}',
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
     * Check if ProductType exists by ID
     *
     * Checks if a ProductType exists with the provided `id`. Returns a `200` status if the ProductType exists, or a `404` status otherwise.
     */
    public function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\ProductTypes\ByID $identifier): void
    {
        $this->executeArguments(self::operation(self::HEAD_BY_ID), path: $identifier);
        return;
    }

    private const array POST_BY_ID = [
        'method' => 'POST',
        'path' => '/{projectKey}/product-types/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_product_types:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Product\\Type',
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
            'type' => '\\CommercetoolsSDK\\DTOs\\Product\\TypeUpdate',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update ProductType by ID
     */
    public function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\ProductTypes\ByID $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\ProductTypes\ByID $params): \CommercetoolsSDK\DTOs\Product\Type
    {
        /** @var \CommercetoolsSDK\DTOs\Product\Type $result */
        $result = $this->executeArguments(self::operation(self::POST_BY_ID), path: $identifier, parameters: $params);
        return $result;
    }
}
