<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\Payments;

final class KeyKey extends \CommercetoolsSDK\Client
{
    private const array DELETE = [
        'method' => 'DELETE',
        'path' => '/{projectKey}/payments/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_payments:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Payment',
        'querySerialization' => [
            'expand' => 'multi',
        ],
    ];

    /**
     * Delete Payment by Key
     *
     * Deletes a Payment in the Project.
     */
    public function delete(\CommercetoolsSDK\PathParams\ByProjectKey\Payments\KeyKey $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\Payments\KeyKey $params): \CommercetoolsSDK\DTOs\Payment
    {
        /** @var \CommercetoolsSDK\DTOs\Payment $result */
        $result = $this->executeArguments(self::operation(self::DELETE), path: $identifier, parameters: $params);
        return $result;
    }

    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/payments/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_payments:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Payment',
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
     * Get Payment by Key
     *
     * Retrieves a Payment with the provided `key`.
     */
    public function get(\CommercetoolsSDK\PathParams\ByProjectKey\Payments\KeyKey $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\Payments\KeyKey $params = null): \CommercetoolsSDK\DTOs\Payment
    {
        /** @var \CommercetoolsSDK\DTOs\Payment $result */
        $result = $this->executeArguments(self::operation(self::GET), path: $identifier, parameters: $params);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/payments/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_payments:{projectKey}',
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
     * Check if Payment exists by Key
     *
     * Checks if a Payment exists with the provided `key`. Returns a `200` status if the Payment exists, or a `404` status otherwise.
     */
    public function head(\CommercetoolsSDK\PathParams\ByProjectKey\Payments\KeyKey $identifier): void
    {
        $this->executeArguments(self::operation(self::HEAD), path: $identifier);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/payments/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_payments:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Payment',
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
            'type' => '\\CommercetoolsSDK\\DTOs\\Payment\\Update',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update Payment by Key
     *
     * Updates a Payment in the Project using one or more [update actions](/api/projects/payments#update-actions).
     */
    public function post(\CommercetoolsSDK\PathParams\ByProjectKey\Payments\KeyKey $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\Payments\KeyKey $params): \CommercetoolsSDK\DTOs\Payment
    {
        /** @var \CommercetoolsSDK\DTOs\Payment $result */
        $result = $this->executeArguments(self::operation(self::POST), path: $identifier, parameters: $params);
        return $result;
    }
}
