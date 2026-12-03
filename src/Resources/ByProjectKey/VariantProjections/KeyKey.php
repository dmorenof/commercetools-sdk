<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\VariantProjections;

final class KeyKey extends \CommercetoolsSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/variant-projections/key={key}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Variant\\Projection',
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
     * Get VariantProjection by Key
     *
     * Retrieves a Variant Projection by its key.
     */
    public function get(\CommercetoolsSDK\PathParams\ByProjectKey\VariantProjections\KeyKey $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\VariantProjections\KeyKey $params = null): \CommercetoolsSDK\DTOs\Variant\Projection
    {
        /** @var \CommercetoolsSDK\DTOs\Variant\Projection $result */
        $result = $this->executeArguments(self::operation(self::GET), path: $identifier, parameters: $params);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/variant-projections/key={key}',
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
            'filter[attributes]' => 'multi',
            'localeProjection' => 'multi',
        ],
    ];

    /**
     * Check if VariantProjection exists by Key
     *
     * Checks if a VariantProjection exists with the provided `key`. Returns a `200` status if the VariantProjection exists, or a `404` status otherwise.
     */
    public function head(\CommercetoolsSDK\PathParams\ByProjectKey\VariantProjections\KeyKey $identifier, ?\CommercetoolsSDK\HeadParams\ByProjectKey\VariantProjections\KeyKey $params = null): void
    {
        $this->executeArguments(self::operation(self::HEAD), path: $identifier, parameters: $params);
        return;
    }
}
