<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\BusinessUnit;

final class ApprovalRuleModeChangedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'approvalRuleMode',
        'type',
    ];

    public \CommercetoolsSDK\Enums\BusinessUnit\ApprovalRuleMode $approvalRuleMode;
    public \CommercetoolsSDK\Enums\BusinessUnit\ApprovalRuleMode $oldApprovalRuleMode;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'approvalRuleMode' => is_string($value) ? $this->approvalRuleMode = \CommercetoolsSDK\Enums\BusinessUnit\ApprovalRuleMode::from($value) : parent::assignMember($name, $value),
            'oldApprovalRuleMode' => is_string($value) ? $this->oldApprovalRuleMode = \CommercetoolsSDK\Enums\BusinessUnit\ApprovalRuleMode::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
