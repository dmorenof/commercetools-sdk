<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\GraphQL;

/**
 * The query, operation name, and variables that are sent to the GraphQL API.
 */
final class Request extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'query',
    ];

    /**
     * Name of the operation, if you defined several operations in `query`.
     */
    public string $operationName;
    /**
     * String representation of the _Source Text_ of the _Document_ that is specified in the [Language section of the GraphQL specification](https://spec.graphql.org/draft/#sec-Language).
     */
    public string $query;
    public \CommercetoolsSDK\DTOs\GraphQL\VariablesMap $variables;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'operationName' => is_string($value) ? $this->operationName = $value : parent::assignMember($name, $value),
            'query' => is_string($value) ? $this->query = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
