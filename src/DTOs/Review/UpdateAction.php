<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Review;

class UpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'ReviewSetAuthorNameAction' => 'CommercetoolsSDK\\DTOs\\Review\\SetAuthorNameAction',
        'ReviewSetCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\Review\\SetCustomFieldAction',
        'ReviewSetCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\Review\\SetCustomTypeAction',
        'ReviewSetCustomerAction' => 'CommercetoolsSDK\\DTOs\\Review\\SetCustomerAction',
        'ReviewSetKeyAction' => 'CommercetoolsSDK\\DTOs\\Review\\SetKeyAction',
        'ReviewSetLocaleAction' => 'CommercetoolsSDK\\DTOs\\Review\\SetLocaleAction',
        'ReviewSetRatingAction' => 'CommercetoolsSDK\\DTOs\\Review\\SetRatingAction',
        'ReviewSetTargetAction' => 'CommercetoolsSDK\\DTOs\\Review\\SetTargetAction',
        'ReviewSetTextAction' => 'CommercetoolsSDK\\DTOs\\Review\\SetTextAction',
        'ReviewSetTitleAction' => 'CommercetoolsSDK\\DTOs\\Review\\SetTitleAction',
        'ReviewTransitionStateAction' => 'CommercetoolsSDK\\DTOs\\Review\\TransitionStateAction',
        'setAuthorName' => 'CommercetoolsSDK\\DTOs\\Review\\SetAuthorNameAction',
        'setCustomField' => 'CommercetoolsSDK\\DTOs\\Review\\SetCustomFieldAction',
        'setCustomType' => 'CommercetoolsSDK\\DTOs\\Review\\SetCustomTypeAction',
        'setCustomer' => 'CommercetoolsSDK\\DTOs\\Review\\SetCustomerAction',
        'setKey' => 'CommercetoolsSDK\\DTOs\\Review\\SetKeyAction',
        'setLocale' => 'CommercetoolsSDK\\DTOs\\Review\\SetLocaleAction',
        'setRating' => 'CommercetoolsSDK\\DTOs\\Review\\SetRatingAction',
        'setTarget' => 'CommercetoolsSDK\\DTOs\\Review\\SetTargetAction',
        'setText' => 'CommercetoolsSDK\\DTOs\\Review\\SetTextAction',
        'setTitle' => 'CommercetoolsSDK\\DTOs\\Review\\SetTitleAction',
        'transitionState' => 'CommercetoolsSDK\\DTOs\\Review\\TransitionStateAction',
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
