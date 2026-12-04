<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Approval;

class RuleUpdateAction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'action';
    public const array DISCRIMINATOR_MAPPING = [
        'ApprovalRuleSetApproversAction' => 'CommercetoolsSDK\\DTOs\\Approval\\RuleSetApproversAction',
        'ApprovalRuleSetCustomFieldAction' => 'CommercetoolsSDK\\DTOs\\Approval\\RuleSetCustomFieldAction',
        'ApprovalRuleSetCustomTypeAction' => 'CommercetoolsSDK\\DTOs\\Approval\\RuleSetCustomTypeAction',
        'ApprovalRuleSetDescriptionAction' => 'CommercetoolsSDK\\DTOs\\Approval\\RuleSetDescriptionAction',
        'ApprovalRuleSetKeyAction' => 'CommercetoolsSDK\\DTOs\\Approval\\RuleSetKeyAction',
        'ApprovalRuleSetNameAction' => 'CommercetoolsSDK\\DTOs\\Approval\\RuleSetNameAction',
        'ApprovalRuleSetPredicateAction' => 'CommercetoolsSDK\\DTOs\\Approval\\RuleSetPredicateAction',
        'ApprovalRuleSetRequestersAction' => 'CommercetoolsSDK\\DTOs\\Approval\\RuleSetRequestersAction',
        'ApprovalRuleSetStatusAction' => 'CommercetoolsSDK\\DTOs\\Approval\\RuleSetStatusAction',
        'setApprovers' => 'CommercetoolsSDK\\DTOs\\Approval\\RuleSetApproversAction',
        'setCustomField' => 'CommercetoolsSDK\\DTOs\\Approval\\RuleSetCustomFieldAction',
        'setCustomType' => 'CommercetoolsSDK\\DTOs\\Approval\\RuleSetCustomTypeAction',
        'setDescription' => 'CommercetoolsSDK\\DTOs\\Approval\\RuleSetDescriptionAction',
        'setKey' => 'CommercetoolsSDK\\DTOs\\Approval\\RuleSetKeyAction',
        'setName' => 'CommercetoolsSDK\\DTOs\\Approval\\RuleSetNameAction',
        'setPredicate' => 'CommercetoolsSDK\\DTOs\\Approval\\RuleSetPredicateAction',
        'setRequesters' => 'CommercetoolsSDK\\DTOs\\Approval\\RuleSetRequestersAction',
        'setStatus' => 'CommercetoolsSDK\\DTOs\\Approval\\RuleSetStatusAction',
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
