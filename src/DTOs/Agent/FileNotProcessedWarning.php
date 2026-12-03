<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Agent;

final class FileNotProcessedWarning extends \CommercetoolsSDK\DTOs\WarningObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'fileName',
        'message',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Name of the file that failed to parse.
     */
    public string $fileName;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'fileName' => is_string($value) ? $this->fileName = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
