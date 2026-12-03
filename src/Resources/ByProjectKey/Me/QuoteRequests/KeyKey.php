<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\Me\QuoteRequests;

final class KeyKey extends \CommercetoolsSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/me/quote-requests/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_my_quote_requests:{projectKey}',
                    'customer_id:{id}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Quote\\Request',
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
     * Get My QuoteRequest by Key
     *
     * Retrieves a QuoteRequest with the provided `key` for the authenticated Customer.
     */
    public function get(\CommercetoolsSDK\PathParams\ByProjectKey\Me\QuoteRequests\KeyKey $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\Me\QuoteRequests\KeyKey $params = null): \CommercetoolsSDK\DTOs\Quote\Request
    {
        /** @var \CommercetoolsSDK\DTOs\Quote\Request $result */
        $result = $this->executeArguments(self::operation(self::GET), path: $identifier, parameters: $params);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/me/quote-requests/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_my_quote_requests:{projectKey}',
                    'customer_id:{id}',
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
     * Check if My QuoteRequest exists by Key
     *
     * Checks if a QuoteRequest exists with the provided `key` for the authenticated Customer.
     * Returns a `200 OK` status if the QuoteRequest exists or a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error otherwise.
     */
    public function head(\CommercetoolsSDK\PathParams\ByProjectKey\Me\QuoteRequests\KeyKey $identifier): void
    {
        $this->executeArguments(self::operation(self::HEAD), path: $identifier);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/me/quote-requests/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_my_quote_requests:{projectKey}',
                    'customer_id:{id}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Quote\\Request',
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
            'type' => '\\CommercetoolsSDK\\DTOs\\My\\QuoteRequestUpdate',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update My QuoteRequest by Key
     *
     * Updates a QuoteRequest for the authenticated Customer using one or more [update actions](/api/projects/quote-requests#update-actions).
     */
    public function post(\CommercetoolsSDK\PathParams\ByProjectKey\Me\QuoteRequests\KeyKey $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\Me\QuoteRequests\KeyKey $params): \CommercetoolsSDK\DTOs\Quote\Request
    {
        /** @var \CommercetoolsSDK\DTOs\Quote\Request $result */
        $result = $this->executeArguments(self::operation(self::POST), path: $identifier, parameters: $params);
        return $result;
    }
}
