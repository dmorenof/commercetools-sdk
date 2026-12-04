<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Quote;

class RequestUpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'QuoteRequestChangeCustomerAction' => 'CommercetoolsSDK\\DTOs\\Quote\\RequestChangeCustomerAction',
        'QuoteRequestChangeQuoteRequestStateAction' => 'CommercetoolsSDK\\DTOs\\Quote\\RequestChangeQuoteRequestStateAction',
        'QuoteRequestSetCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\Quote\\RequestSetCustomFieldAction',
        'QuoteRequestSetCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\Quote\\RequestSetCustomTypeAction',
        'QuoteRequestTransitionStateAction' => 'CommercetoolsSDK\\DTOs\\Quote\\RequestTransitionStateAction',
        'changeCustomer' => 'CommercetoolsSDK\\DTOs\\Quote\\RequestChangeCustomerAction',
        'changeQuoteRequestState' => 'CommercetoolsSDK\\DTOs\\Quote\\RequestChangeQuoteRequestStateAction',
        'setCustomField' => 'CommercetoolsSDK\\DTOs\\Quote\\RequestSetCustomFieldAction',
        'setCustomType' => 'CommercetoolsSDK\\DTOs\\Quote\\RequestSetCustomTypeAction',
        'transitionState' => 'CommercetoolsSDK\\DTOs\\Quote\\RequestTransitionStateAction',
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
