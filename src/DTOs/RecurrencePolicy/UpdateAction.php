<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\RecurrencePolicy;

class UpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'RecurrencePolicySetDescriptionAction' => 'CommercetoolsSDK\\DTOs\\RecurrencePolicy\\SetDescriptionAction',
        'RecurrencePolicySetKeyAction' => 'CommercetoolsSDK\\DTOs\\RecurrencePolicy\\SetKeyAction',
        'RecurrencePolicySetMinDaysBetweenOrdersAction' => 'CommercetoolsSDK\\DTOs\\RecurrencePolicy\\SetMinDaysBetweenOrdersAction',
        'RecurrencePolicySetNameAction' => 'CommercetoolsSDK\\DTOs\\RecurrencePolicy\\SetNameAction',
        'RecurrencePolicySetScheduleAction' => 'CommercetoolsSDK\\DTOs\\RecurrencePolicy\\SetScheduleAction',
        'setDescription' => 'CommercetoolsSDK\\DTOs\\RecurrencePolicy\\SetDescriptionAction',
        'setKey' => 'CommercetoolsSDK\\DTOs\\RecurrencePolicy\\SetKeyAction',
        'setMinDaysBetweenOrders' => 'CommercetoolsSDK\\DTOs\\RecurrencePolicy\\SetMinDaysBetweenOrdersAction',
        'setName' => 'CommercetoolsSDK\\DTOs\\RecurrencePolicy\\SetNameAction',
        'setSchedule' => 'CommercetoolsSDK\\DTOs\\RecurrencePolicy\\SetScheduleAction',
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
