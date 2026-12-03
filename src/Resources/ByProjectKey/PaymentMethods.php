<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey;

final class PaymentMethods extends \CommercetoolsSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/payment-methods',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_payment_methods:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Payment\\MethodPagedQuery\\Response',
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
     * Query PaymentMethods
     *
     * Retrieves all PaymentMethods in the Project.
     */
    public function get(string $projectKey, ?\CommercetoolsSDK\GetParams\ByProjectKey\PaymentMethods $params = null): \CommercetoolsSDK\DTOs\Payment\MethodPagedQuery\Response
    {
        /** @var \CommercetoolsSDK\DTOs\Payment\MethodPagedQuery\Response $result */
        $result = $this->executeArguments(self::operation(self::GET), path: ['projectKey' => $projectKey], parameters: $params);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/payment-methods',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_payment_methods:{projectKey}',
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
     * Check if PaymentMethod exists by Query Predicate
     *
     * Checks if one or more PaymentMethods exist for the provided query predicate.
     * Returns a `200` status if any PaymentMethods match the query predicate, or a `404` status otherwise.
     */
    public function head(string $projectKey, ?\CommercetoolsSDK\HeadParams\ByProjectKey\PaymentMethods $params = null): void
    {
        $this->executeArguments(self::operation(self::HEAD), path: ['projectKey' => $projectKey], parameters: $params);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/payment-methods',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_payment_methods:{projectKey}',
                ],
            ],
        ],
        'success' => [
            201,
        ],
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Payment\\Method',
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
            'type' => '\\CommercetoolsSDK\\DTOs\\Payment\\MethodDraft',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Create PaymentMethod
     *
     * Creates a PaymentMethod in the Project.
     * This request generates the [PaymentMethodCreated](ctp:api:type:PaymentMethodCreatedMessage) Message.
     */
    public function post(string $projectKey, \CommercetoolsSDK\PostParams\ByProjectKey\PaymentMethods $params): \CommercetoolsSDK\DTOs\Payment\Method
    {
        /** @var \CommercetoolsSDK\DTOs\Payment\Method $result */
        $result = $this->executeArguments(self::operation(self::POST), path: ['projectKey' => $projectKey], parameters: $params);
        return $result;
    }

    private const array DELETE_BY_ID = [
        'method' => 'DELETE',
        'path' => '/{projectKey}/payment-methods/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_payment_methods:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Payment\\Method',
        'querySerialization' => [
            'expand' => 'multi',
        ],
    ];

    /**
     * Delete PaymentMethod by ID
     *
     * Deletes a PaymentMethod in the Project.
     * This request generates the [PaymentMethodDeleted](ctp:api:type:PaymentMethodDeletedMessage) Message.
     */
    public function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\PaymentMethods\ByID $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\PaymentMethods\ByID $params): \CommercetoolsSDK\DTOs\Payment\Method
    {
        /** @var \CommercetoolsSDK\DTOs\Payment\Method $result */
        $result = $this->executeArguments(self::operation(self::DELETE_BY_ID), path: $identifier, parameters: $params);
        return $result;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/{projectKey}/payment-methods/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_payment_methods:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Payment\\Method',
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
     * Get PaymentMethod by ID
     *
     * Retrieves a PaymentMethod with the provided `id`.
     */
    public function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\PaymentMethods\ByID $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\PaymentMethods\ByID $params = null): \CommercetoolsSDK\DTOs\Payment\Method
    {
        /** @var \CommercetoolsSDK\DTOs\Payment\Method $result */
        $result = $this->executeArguments(self::operation(self::GET_BY_ID), path: $identifier, parameters: $params);
        return $result;
    }

    private const array HEAD_BY_ID = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/payment-methods/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_payment_methods:{projectKey}',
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
     * Check if PaymentMethod exists by ID
     *
     * Checks if a PaymentMethod exists with the provided `id`.
     * Returns a `200` status if the PaymentMethod exists, or a `404` status otherwise.
     */
    public function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\PaymentMethods\ByID $identifier): void
    {
        $this->executeArguments(self::operation(self::HEAD_BY_ID), path: $identifier);
        return;
    }

    private const array POST_BY_ID = [
        'method' => 'POST',
        'path' => '/{projectKey}/payment-methods/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_payment_methods:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Payment\\Method',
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
            'type' => '\\CommercetoolsSDK\\DTOs\\Payment\\MethodUpdate',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update PaymentMethod by ID
     *
     * Updates a PaymentMethod in the Project using one or more [update actions](/api/projects/payment-methods#update-actions).
     */
    public function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\PaymentMethods\ByID $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\PaymentMethods\ByID $params): \CommercetoolsSDK\DTOs\Payment\Method
    {
        /** @var \CommercetoolsSDK\DTOs\Payment\Method $result */
        $result = $this->executeArguments(self::operation(self::POST_BY_ID), path: $identifier, parameters: $params);
        return $result;
    }
}
