<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\McpServer;

final class SetToolOutputFormattingAction extends \CommercetoolsSDK\DTOs\McpServer\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\Enums\McpServer\ToolOutputFormatting $toolOutputFormatting;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'toolOutputFormatting' => is_string($value) ? $this->toolOutputFormatting = \CommercetoolsSDK\Enums\McpServer\ToolOutputFormatting::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
