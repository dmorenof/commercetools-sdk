<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\RecurrencePolicy;

class Schedule extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'type';
    public const array DISCRIMINATOR_MAPPING = [
        'DayOfMonthSchedule' => 'CommercetoolsSDK\\DTOs\\DayOfMonthSchedule',
        'StandardSchedule' => 'CommercetoolsSDK\\DTOs\\StandardSchedule',
        'dayOfMonth' => 'CommercetoolsSDK\\DTOs\\DayOfMonthSchedule',
        'standard' => 'CommercetoolsSDK\\DTOs\\StandardSchedule',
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
