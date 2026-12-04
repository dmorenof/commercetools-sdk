<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\RecurringOrder;

class UpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'RecurringOrderRequestOrderNowAction' => 'CommercetoolsSDK\\DTOs\\RecurringOrder\\RequestOrderNowAction',
        'RecurringOrderSetCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\RecurringOrder\\SetCustomFieldAction',
        'RecurringOrderSetCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\RecurringOrder\\SetCustomTypeAction',
        'RecurringOrderSetExpiresAtAction' => 'CommercetoolsSDK\\DTOs\\RecurringOrder\\SetExpiresAtAction',
        'RecurringOrderSetKeyAction' => 'CommercetoolsSDK\\DTOs\\RecurringOrder\\SetKeyAction',
        'RecurringOrderSetOrderSkipConfigurationAction' => 'CommercetoolsSDK\\DTOs\\RecurringOrder\\SetOrderSkipConfigurationAction',
        'RecurringOrderSetScheduleAction' => 'CommercetoolsSDK\\DTOs\\RecurringOrder\\SetScheduleAction',
        'RecurringOrderSetStartsAtAction' => 'CommercetoolsSDK\\DTOs\\RecurringOrder\\SetStartsAtAction',
        'RecurringOrderSetStateAction' => 'CommercetoolsSDK\\DTOs\\RecurringOrder\\SetStateAction',
        'RecurringOrderTransitionStateAction' => 'CommercetoolsSDK\\DTOs\\RecurringOrder\\TransitionStateAction',
        'requestOrderNow' => 'CommercetoolsSDK\\DTOs\\RecurringOrder\\RequestOrderNowAction',
        'setCustomField' => 'CommercetoolsSDK\\DTOs\\RecurringOrder\\SetCustomFieldAction',
        'setCustomType' => 'CommercetoolsSDK\\DTOs\\RecurringOrder\\SetCustomTypeAction',
        'setExpiresAt' => 'CommercetoolsSDK\\DTOs\\RecurringOrder\\SetExpiresAtAction',
        'setKey' => 'CommercetoolsSDK\\DTOs\\RecurringOrder\\SetKeyAction',
        'setOrderSkipConfiguration' => 'CommercetoolsSDK\\DTOs\\RecurringOrder\\SetOrderSkipConfigurationAction',
        'setRecurringOrderState' => 'CommercetoolsSDK\\DTOs\\RecurringOrder\\SetStateAction',
        'setSchedule' => 'CommercetoolsSDK\\DTOs\\RecurringOrder\\SetScheduleAction',
        'setStartsAt' => 'CommercetoolsSDK\\DTOs\\RecurringOrder\\SetStartsAtAction',
        'transitionState' => 'CommercetoolsSDK\\DTOs\\RecurringOrder\\TransitionStateAction',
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
