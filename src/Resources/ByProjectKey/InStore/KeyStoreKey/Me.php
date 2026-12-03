<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey;

final class Me extends \CommercetoolsSDK\Client
{
    private const array DELETE = [
        'method' => 'DELETE',
        'path' => '/{projectKey}/in-store/key={storeKey}/me',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_my_profile:{projectKey}',
                    'manage_my_profile:{projectKey}:{storeKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Customer',
    ];

    /**
     * Delete My Customer in Store
     *
     * Deletes the Customer in a [Store](ctp:api:type:Store). Returns a `200` status if successful.
     *
     * A [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned in the following scenarios:
     *
     * - If no Customer exists with the `id` specified in the [customer:{id}](/scopes#internal-oauth) scope.
     * - If the Customer exists but is associated with a different Store than what is specified in the `manage_my_profile:{projectKey}:{storeKey}` scope.
     */
    public function delete(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Me $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\InStore\KeyStoreKey\Me $params): \CommercetoolsSDK\DTOs\Customer
    {
        /** @var \CommercetoolsSDK\DTOs\Customer $result */
        $result = $this->executeArguments(self::operation(self::DELETE), path: $identifier, parameters: $params);
        return $result;
    }

    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/in-store/key={storeKey}/me',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_my_profile:{projectKey}',
                    'manage_my_profile:{projectKey}:{storeKey}',
                    'customer_id:{id}',
                ],
            ],
        ],
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Customer',
        'querySerialization' => [
            '/^var[.][a-zA-Z0-9]+$/' => 'multi',
            'expand' => 'multi',
            'sort' => 'multi',
            'where' => 'multi',
        ],
    ];

    /**
     * Get My Customer in Store
     *
     * Returns a Customer for a given Query Predicate in a [Store](ctp:api:type:Store). Returns a `200` status if successful.
     *
     * A [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned in the following scenarios:
     *
     * - If no Customer exists in the Store for the given Query Predicate.
     * - If a Customer exists in the Store for the given Query Predicate, but does not have an `id` value that matches the [customer:{id}](/scopes#internal-oauth) scope.
     * - If a Customer exists for the given Query Predicate but is associated with a different Store than what is specified in the `manage_my_profile:{projectKey}:{storeKey}` scope.
     */
    public function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Me $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\InStore\KeyStoreKey\Me $params = null): \CommercetoolsSDK\DTOs\Customer
    {
        /** @var \CommercetoolsSDK\DTOs\Customer $result */
        $result = $this->executeArguments(self::operation(self::GET), path: $identifier, parameters: $params);
        return $result;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/in-store/key={storeKey}/me',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_my_profile:{projectKey}',
                    'manage_my_profile:{projectKey}:{storeKey}',
                    'customer_id:{id}',
                ],
            ],
        ],
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Customer',
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\My\\CustomerUpdate',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update My Customer in Store
     *
     * Updates the Customer in a [Store](ctp:api:type:Store). Returns a `200` status if successful.
     *
     * A [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned in the following scenarios:
     *
     * - If no Customer exists with the `id` specified in the [customer:{id}](/scopes#internal-oauth) scope.
     * - If the Customer exists but is associated with a different Store than what is specified in the `manage_my_profile:{projectKey}:{storeKey}` scope.
     */
    public function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Me $identifier, \CommercetoolsSDK\DTOs\My\CustomerUpdate $payload): \CommercetoolsSDK\DTOs\Customer
    {
        /** @var \CommercetoolsSDK\DTOs\Customer $result */
        $result = $this->executeBody(self::operation(self::POST), $payload, path: $identifier);
        return $result;
    }
}
