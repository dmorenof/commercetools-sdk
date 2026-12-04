<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

class StagedQuoteUpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'StagedQuoteChangeStagedQuoteStateAction' => 'CommercetoolsSDK\\DTOs\\StagedQuoteChangeStagedQuoteStateAction',
        'StagedQuoteSetCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\StagedQuoteSetCustomFieldAction',
        'StagedQuoteSetCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\StagedQuoteSetCustomTypeAction',
        'StagedQuoteSetSellerCommentAction' => 'CommercetoolsSDK\\DTOs\\StagedQuoteSetSellerCommentAction',
        'StagedQuoteSetValidToAction' => 'CommercetoolsSDK\\DTOs\\StagedQuoteSetValidToAction',
        'StagedQuoteTransitionStateAction' => 'CommercetoolsSDK\\DTOs\\StagedQuoteTransitionStateAction',
        'changeStagedQuoteState' => 'CommercetoolsSDK\\DTOs\\StagedQuoteChangeStagedQuoteStateAction',
        'setCustomField' => 'CommercetoolsSDK\\DTOs\\StagedQuoteSetCustomFieldAction',
        'setCustomType' => 'CommercetoolsSDK\\DTOs\\StagedQuoteSetCustomTypeAction',
        'setSellerComment' => 'CommercetoolsSDK\\DTOs\\StagedQuoteSetSellerCommentAction',
        'setValidTo' => 'CommercetoolsSDK\\DTOs\\StagedQuoteSetValidToAction',
        'transitionState' => 'CommercetoolsSDK\\DTOs\\StagedQuoteTransitionStateAction',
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
