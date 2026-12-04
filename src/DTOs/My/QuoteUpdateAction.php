<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

class QuoteUpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'MyQuoteChangeMyQuoteStateAction' => 'CommercetoolsSDK\\DTOs\\My\\QuoteChangeMyQuoteStateAction',
        'changeMyQuoteState' => 'CommercetoolsSDK\\DTOs\\My\\QuoteChangeMyQuoteStateAction',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public string $action;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'action' => is_string($value) ? $this->action = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
