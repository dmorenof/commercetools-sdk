<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\Orders;

final class OrderNumberOrderNumber extends \CommercetoolsSDK\Client
{
    private const array DELETE = [
        'method' => 'DELETE',
        'path' => '/{projectKey}/orders/order-number={orderNumber}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_orders:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Order',
        'querySerialization' => [
            'expand' => 'multi',
        ],
    ];

    /**
     * Delete Order by OrderNumber
     *
     * Deletes an Order in the Project.
     * Deleting an Order produces the [OrderDeleted](ctp:api:type:OrderDeletedMessage) Message.
     */
    public function delete(\CommercetoolsSDK\PathParams\ByProjectKey\Orders\OrderNumberOrderNumber $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\Orders\OrderNumberOrderNumber $params): \CommercetoolsSDK\DTOs\Order
    {
        /** @var \CommercetoolsSDK\DTOs\Order $result */
        $result = $this->executeArguments(self::operation(self::DELETE), path: $identifier, parameters: $params);
        return $result;
    }

    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/orders/order-number={orderNumber}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_orders:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Order',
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
     * Get Order by OrderNumber
     *
     * Retrieves an Order with the provided `orderNumber`.
     */
    public function get(\CommercetoolsSDK\PathParams\ByProjectKey\Orders\OrderNumberOrderNumber $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\Orders\OrderNumberOrderNumber $params = null): \CommercetoolsSDK\DTOs\Order
    {
        /** @var \CommercetoolsSDK\DTOs\Order $result */
        $result = $this->executeArguments(self::operation(self::GET), path: $identifier, parameters: $params);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/orders/order-number={orderNumber}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_orders:{projectKey}',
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
     * Check if Order exists by OrderNumber
     *
     * Checks if an Order exists with the provided `orderNumber`. Returns a `200` status if the Order exists, or a `404` status otherwise.
     */
    public function head(\CommercetoolsSDK\PathParams\ByProjectKey\Orders\OrderNumberOrderNumber $identifier): void
    {
        $this->executeArguments(self::operation(self::HEAD), path: $identifier);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/orders/order-number={orderNumber}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_orders:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Order',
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
            'type' => '\\CommercetoolsSDK\\DTOs\\Order\\Update',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update Order by OrderNumber
     *
     * Updates an Order in the Project using one or more [update actions](/api/projects/orders#update-actions).
     */
    public function post(\CommercetoolsSDK\PathParams\ByProjectKey\Orders\OrderNumberOrderNumber $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\Orders\OrderNumberOrderNumber $params): \CommercetoolsSDK\DTOs\Order
    {
        /** @var \CommercetoolsSDK\DTOs\Order $result */
        $result = $this->executeArguments(self::operation(self::POST), path: $identifier, parameters: $params);
        return $result;
    }
}
