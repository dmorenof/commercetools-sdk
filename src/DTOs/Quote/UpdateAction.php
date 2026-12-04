<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Quote;

class UpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'QuoteChangeCustomerAction' => 'CommercetoolsSDK\\DTOs\\Quote\\ChangeCustomerAction',
        'QuoteChangeQuoteStateAction' => 'CommercetoolsSDK\\DTOs\\Quote\\ChangeQuoteStateAction',
        'QuoteRequestQuoteRenegotiationAction' => 'CommercetoolsSDK\\DTOs\\Quote\\RequestQuoteRenegotiationAction',
        'QuoteSetCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\Quote\\SetCustomFieldAction',
        'QuoteSetCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\Quote\\SetCustomTypeAction',
        'QuoteTransitionStateAction' => 'CommercetoolsSDK\\DTOs\\Quote\\TransitionStateAction',
        'changeCustomer' => 'CommercetoolsSDK\\DTOs\\Quote\\ChangeCustomerAction',
        'changeQuoteState' => 'CommercetoolsSDK\\DTOs\\Quote\\ChangeQuoteStateAction',
        'requestQuoteRenegotiation' => 'CommercetoolsSDK\\DTOs\\Quote\\RequestQuoteRenegotiationAction',
        'setCustomField' => 'CommercetoolsSDK\\DTOs\\Quote\\SetCustomFieldAction',
        'setCustomType' => 'CommercetoolsSDK\\DTOs\\Quote\\SetCustomTypeAction',
        'transitionState' => 'CommercetoolsSDK\\DTOs\\Quote\\TransitionStateAction',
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
