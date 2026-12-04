<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * Represents a warning related to the returned response.
 */
class WarningObject extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'code',
        'message',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'code';
    public const array DISCRIMINATOR_MAPPING = [
        'AgentFileNotProcessedWarning' => 'CommercetoolsSDK\\DTOs\\Agent\\FileNotProcessedWarning',
        'AgentProductsNotFoundWarning' => 'CommercetoolsSDK\\DTOs\\Agent\\ProductsNotFoundWarning',
        'CannotChangeReservationExpiry' => 'CommercetoolsSDK\\DTOs\\Cannot\\ChangeReservationExpiryWarning',
        'CannotChangeReservationExpiryWarning' => 'CommercetoolsSDK\\DTOs\\Cannot\\ChangeReservationExpiryWarning',
        'CannotCreateReservation' => 'CommercetoolsSDK\\DTOs\\Cannot\\CreateReservationWarning',
        'CannotCreateReservationWarning' => 'CommercetoolsSDK\\DTOs\\Cannot\\CreateReservationWarning',
        'CannotUpdateReservation' => 'CommercetoolsSDK\\DTOs\\Cannot\\UpdateReservationWarning',
        'CannotUpdateReservationWarning' => 'CommercetoolsSDK\\DTOs\\Cannot\\UpdateReservationWarning',
        'FileNotProcessed' => 'CommercetoolsSDK\\DTOs\\Agent\\FileNotProcessedWarning',
        'ImageProcessingOngoing' => 'CommercetoolsSDK\\DTOs\\ImageProcessingOngoingWarning',
        'ImageProcessingOngoingWarning' => 'CommercetoolsSDK\\DTOs\\ImageProcessingOngoingWarning',
        'ProductsNotFound' => 'CommercetoolsSDK\\DTOs\\Agent\\ProductsNotFoundWarning',
        'StoreSettingOngoing' => 'CommercetoolsSDK\\DTOs\\Store\\SettingOngoingWarning',
        'StoreSettingOngoingWarning' => 'CommercetoolsSDK\\DTOs\\Store\\SettingOngoingWarning',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Identifier for the type of warning.
     */
    public string $code;
    /**
     * Contains information about the returned response.
     */
    public string $message;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'code' => is_string($value) ? $this->code = $value : parent::assignMember($name, $value),
            'message' => is_string($value) ? $this->message = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
