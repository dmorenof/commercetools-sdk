<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Project;

final class ChangeMessagesConfigurationAction extends \CommercetoolsSDK\DTOs\Project\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'messagesConfiguration',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\MessagesConfigurationDraft $messagesConfiguration;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'messagesConfiguration' => $value instanceof \stdClass ? $this->messagesConfiguration = new \CommercetoolsSDK\DTOs\MessagesConfigurationDraft($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
