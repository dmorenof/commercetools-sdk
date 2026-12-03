<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Approval;

final class RuleSetApproversAction extends \CommercetoolsSDK\DTOs\Approval\RuleUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'approvers',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Approver\HierarchyDraft $approvers;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'approvers' => $value instanceof \stdClass ? $this->approvers = new \CommercetoolsSDK\DTOs\Approver\HierarchyDraft($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
