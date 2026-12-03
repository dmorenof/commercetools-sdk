<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\PaymentMethods;

final class KeyKey extends \CommercetoolsSDK\Client
{
    private const array DELETE = [
        'method' => 'DELETE',
        'path' => '/{projectKey}/payment-methods/key={key}',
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
     * Delete PaymentMethod by Key
     *
     * Deletes a PaymentMethod in the Project.
     * This request generates the [PaymentMethodDeleted](ctp:api:type:PaymentMethodDeletedMessage) Message.
     */
    public function delete(\CommercetoolsSDK\PathParams\ByProjectKey\PaymentMethods\KeyKey $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\PaymentMethods\KeyKey $params): \CommercetoolsSDK\DTOs\Payment\Method
    {
        /** @var \CommercetoolsSDK\DTOs\Payment\Method $result */
        $result = $this->executeArguments(self::operation(self::DELETE), path: $identifier, parameters: $params);
        return $result;
    }

    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/payment-methods/key={key}',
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
     * Get PaymentMethod by Key
     *
     * Retrieves a PaymentMethod with the provided `key`.
     */
    public function get(\CommercetoolsSDK\PathParams\ByProjectKey\PaymentMethods\KeyKey $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\PaymentMethods\KeyKey $params = null): \CommercetoolsSDK\DTOs\Payment\Method
    {
        /** @var \CommercetoolsSDK\DTOs\Payment\Method $result */
        $result = $this->executeArguments(self::operation(self::GET), path: $identifier, parameters: $params);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/payment-methods/key={key}',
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
     * Check if PaymentMethod exists by Key
     *
     * Checks if a PaymentMethod exists with the provided `key`.
     * Returns a `200` status if the PaymentMethod exists, or a `404` status otherwise.
     */
    public function head(\CommercetoolsSDK\PathParams\ByProjectKey\PaymentMethods\KeyKey $identifier): void
    {
        $this->executeArguments(self::operation(self::HEAD), path: $identifier);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/payment-methods/key={key}',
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
     * Update PaymentMethod by Key
     *
     * Updates a PaymentMethod in the Project using one or more [update actions](/api/projects/payment-methods#update-actions).
     */
    public function post(\CommercetoolsSDK\PathParams\ByProjectKey\PaymentMethods\KeyKey $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\PaymentMethods\KeyKey $params): \CommercetoolsSDK\DTOs\Payment\Method
    {
        /** @var \CommercetoolsSDK\DTOs\Payment\Method $result */
        $result = $this->executeArguments(self::operation(self::POST), path: $identifier, parameters: $params);
        return $result;
    }
}
