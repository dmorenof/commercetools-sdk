<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

class EditResult extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'type';
    public const array DISCRIMINATOR_MAPPING = [
        'Applied' => 'CommercetoolsSDK\\DTOs\\Order\\EditApplied',
        'NotProcessed' => 'CommercetoolsSDK\\DTOs\\Order\\EditNotProcessed',
        'OrderEditApplied' => 'CommercetoolsSDK\\DTOs\\Order\\EditApplied',
        'OrderEditNotProcessed' => 'CommercetoolsSDK\\DTOs\\Order\\EditNotProcessed',
        'OrderEditPreviewFailure' => 'CommercetoolsSDK\\DTOs\\Order\\EditPreviewFailure',
        'OrderEditPreviewSuccess' => 'CommercetoolsSDK\\DTOs\\Order\\EditPreviewSuccess',
        'PreviewFailure' => 'CommercetoolsSDK\\DTOs\\Order\\EditPreviewFailure',
        'PreviewSuccess' => 'CommercetoolsSDK\\DTOs\\Order\\EditPreviewSuccess',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public string $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
