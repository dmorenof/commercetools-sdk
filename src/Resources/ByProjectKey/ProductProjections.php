<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey;

final class ProductProjections extends \CommercetoolsSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/product-projections',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_products:{projectKey}',
                    'view_published_products:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Product\\ProjectionPagedQuery\\Response',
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
            'filter[attributes]' => 'multi',
            'localeProjection' => 'multi',
            'priceCustomerGroupAssignments' => 'multi',
            'sort' => 'multi',
            'where' => 'multi',
        ],
    ];

    /**
     * Query ProductProjections
     *
     * Retrieves the [projected](/api/projects/productProjections#projection-dimensions) representation of [Products](ctp:api:type:Product) by [query predicates](/api/predicates/query).
     *
     * By default, this endpoint returns the `current` representation of Products where the `published` flag is `true`.
     * If a Product is unpublished (`published=false`), the endpoint returns a [Not Found](/api/errors#404-not-found) error.
     *
     * Required access scopes:
     *
     * - To retrieve the current representation of published Products (published data), the `view_published_products:{projectKey}` scope is required.
     *
     * - To retrieve the staged representation of Products (draft data) or access unpublished Products, the API Client must have the `view_products:{projectKey}` scope.
     */
    public function get(string $projectKey, ?\CommercetoolsSDK\GetParams\ByProjectKey\ProductProjections $params = null): \CommercetoolsSDK\DTOs\Product\ProjectionPagedQuery\Response
    {
        /** @var \CommercetoolsSDK\DTOs\Product\ProjectionPagedQuery\Response $result */
        $result = $this->executeArguments(self::operation(self::GET), path: ['projectKey' => $projectKey], parameters: $params);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/product-projections',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_products:{projectKey}',
                    'view_published_products:{projectKey}',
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
     * Check if ProductProjection exists by Query Predicate
     *
     * Checks if the current or staged representation of a Product exists for the provided query predicate. Returns a `200` status if any ProductProjections match the query predicate, or a `404` status otherwise.
     */
    public function head(string $projectKey, ?\CommercetoolsSDK\HeadParams\ByProjectKey\ProductProjections $params = null): void
    {
        $this->executeArguments(self::operation(self::HEAD), path: ['projectKey' => $projectKey], parameters: $params);
        return;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/{projectKey}/product-projections/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_products:{projectKey}',
                    'view_published_products:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Product\\Projection',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
        'querySerialization' => [
            'expand' => 'multi',
            'filter[attributes]' => 'multi',
            'localeProjection' => 'multi',
            'priceCustomerGroupAssignments' => 'multi',
        ],
    ];

    /**
     * Get ProductProjection by ID
     *
     * Retrieves the [projected](/api/projects/productProjections#projection-dimensions) representation of a [Product](ctp:api:type:Product) by its ID.
     *
     * By default, this endpoint returns the `current` representation of Products where the `published` flag is `true`.
     * If a Product is unpublished (`published=false`), the endpoint returns a [Not Found](/api/errors#404-not-found) error.
     *
     * Required access scopes:
     *
     * - To retrieve the current representation of published Products (published data), the `view_published_products:{projectKey}` scope is required.
     *
     * - To retrieve the staged representation of Products (draft data) or access unpublished Products, the API Client must have the `view_products:{projectKey}` scope.
     */
    public function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\ProductProjections\ByID $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\ProductProjections\ByID $params = null): \CommercetoolsSDK\DTOs\Product\Projection
    {
        /** @var \CommercetoolsSDK\DTOs\Product\Projection $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_ID), path: $identifier, parameters: $params);
        return $result;
    }

    private const array HEAD_BY_ID = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/product-projections/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_products:{projectKey}',
                    'view_published_products:{projectKey}',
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
     * Check if ProductProjection exists by ID
     *
     * Checks if the current or staged representation of a Product exists with the provided `id`. Returns a `200` status if the ProductProjection exists, or a `404` status otherwise.
     */
    public function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\ProductProjections\ByID $identifier): void
    {
        $this->executeArguments(self::operation(self::HEAD_BY_ID), path: $identifier);
        return;
    }
}
