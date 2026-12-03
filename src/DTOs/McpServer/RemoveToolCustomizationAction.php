<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\McpServer;

final class RemoveToolCustomizationAction extends \CommercetoolsSDK\DTOs\McpServer\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'toolCustomization',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\RemoveToolCustomizationTarget $toolCustomization;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'toolCustomization' => $value instanceof \stdClass ? $this->toolCustomization = new \CommercetoolsSDK\DTOs\RemoveToolCustomizationTarget($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
