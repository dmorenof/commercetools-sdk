<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Approval;

final class RuleApproversSetMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'approvers',
        'createdAt',
        'id',
        'lastModifiedAt',
        'oldApprovers',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Approver\Hierarchy $approvers;
    public \CommercetoolsSDK\DTOs\Approver\Hierarchy $oldApprovers;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'approvers' => $value instanceof \stdClass ? $this->approvers = new \CommercetoolsSDK\DTOs\Approver\Hierarchy($value) : parent::assignMember($name, $value),
            'oldApprovers' => $value instanceof \stdClass ? $this->oldApprovers = new \CommercetoolsSDK\DTOs\Approver\Hierarchy($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
