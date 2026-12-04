<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Subscription;

class UpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'SubscriptionChangeDestinationAction' => 'CommercetoolsSDK\\DTOs\\Subscription\\ChangeDestinationAction',
        'SubscriptionSetChangesAction' => 'CommercetoolsSDK\\DTOs\\Subscription\\SetChangesAction',
        'SubscriptionSetEventsAction' => 'CommercetoolsSDK\\DTOs\\Subscription\\SetEventsAction',
        'SubscriptionSetKeyAction' => 'CommercetoolsSDK\\DTOs\\Subscription\\SetKeyAction',
        'SubscriptionSetMessagesAction' => 'CommercetoolsSDK\\DTOs\\Subscription\\SetMessagesAction',
        'changeDestination' => 'CommercetoolsSDK\\DTOs\\Subscription\\ChangeDestinationAction',
        'setChanges' => 'CommercetoolsSDK\\DTOs\\Subscription\\SetChangesAction',
        'setEvents' => 'CommercetoolsSDK\\DTOs\\Subscription\\SetEventsAction',
        'setKey' => 'CommercetoolsSDK\\DTOs\\Subscription\\SetKeyAction',
        'setMessages' => 'CommercetoolsSDK\\DTOs\\Subscription\\SetMessagesAction',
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
