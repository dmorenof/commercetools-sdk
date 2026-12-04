<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Extension;

class UpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'ExtensionChangeDestinationAction' => 'CommercetoolsSDK\\DTOs\\Extension\\ChangeDestinationAction',
        'ExtensionChangeTriggersAction' => 'CommercetoolsSDK\\DTOs\\Extension\\ChangeTriggersAction',
        'ExtensionSetAdditionalContextAction' => 'CommercetoolsSDK\\DTOs\\Extension\\SetAdditionalContextAction',
        'ExtensionSetDependenciesAction' => 'CommercetoolsSDK\\DTOs\\Extension\\SetDependenciesAction',
        'ExtensionSetExpansionPathsAction' => 'CommercetoolsSDK\\DTOs\\Extension\\SetExpansionPathsAction',
        'ExtensionSetKeyAction' => 'CommercetoolsSDK\\DTOs\\Extension\\SetKeyAction',
        'ExtensionSetTimeoutInMsAction' => 'CommercetoolsSDK\\DTOs\\Extension\\SetTimeoutInMsAction',
        'changeDestination' => 'CommercetoolsSDK\\DTOs\\Extension\\ChangeDestinationAction',
        'changeTriggers' => 'CommercetoolsSDK\\DTOs\\Extension\\ChangeTriggersAction',
        'setAdditionalContext' => 'CommercetoolsSDK\\DTOs\\Extension\\SetAdditionalContextAction',
        'setDependencies' => 'CommercetoolsSDK\\DTOs\\Extension\\SetDependenciesAction',
        'setExpansionPaths' => 'CommercetoolsSDK\\DTOs\\Extension\\SetExpansionPathsAction',
        'setKey' => 'CommercetoolsSDK\\DTOs\\Extension\\SetKeyAction',
        'setTimeoutInMs' => 'CommercetoolsSDK\\DTOs\\Extension\\SetTimeoutInMsAction',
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
