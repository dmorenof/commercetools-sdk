<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\McpServer;

final class SetJsonOutputFilteringAction extends \CommercetoolsSDK\DTOs\McpServer\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\McpServer\JsonOutputFiltering $jsonOutputFiltering;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'jsonOutputFiltering' => $value instanceof \stdClass ? $this->jsonOutputFiltering = new \CommercetoolsSDK\DTOs\McpServer\JsonOutputFiltering($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
