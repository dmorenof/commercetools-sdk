<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

class EditUpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'OrderEditAddStagedActionAction' => 'CommercetoolsSDK\\DTOs\\Order\\EditAddStagedActionAction',
        'OrderEditSetCommentAction' => 'CommercetoolsSDK\\DTOs\\Order\\EditSetCommentAction',
        'OrderEditSetCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\Order\\EditSetCustomFieldAction',
        'OrderEditSetCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\Order\\EditSetCustomTypeAction',
        'OrderEditSetKeyAction' => 'CommercetoolsSDK\\DTOs\\Order\\EditSetKeyAction',
        'OrderEditSetStagedActionsAction' => 'CommercetoolsSDK\\DTOs\\Order\\EditSetStagedActionsAction',
        'addStagedAction' => 'CommercetoolsSDK\\DTOs\\Order\\EditAddStagedActionAction',
        'setComment' => 'CommercetoolsSDK\\DTOs\\Order\\EditSetCommentAction',
        'setCustomField' => 'CommercetoolsSDK\\DTOs\\Order\\EditSetCustomFieldAction',
        'setCustomType' => 'CommercetoolsSDK\\DTOs\\Order\\EditSetCustomTypeAction',
        'setKey' => 'CommercetoolsSDK\\DTOs\\Order\\EditSetKeyAction',
        'setStagedActions' => 'CommercetoolsSDK\\DTOs\\Order\\EditSetStagedActionsAction',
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
