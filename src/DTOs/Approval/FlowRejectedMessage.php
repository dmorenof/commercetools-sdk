<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Approval;

final class FlowRejectedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'associate',
        'createdAt',
        'id',
        'lastModifiedAt',
        'order',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Customer\Reference $associate;
    public \CommercetoolsSDK\DTOs\Order\Reference $order;
    /**
     * Description of the reason why the [Approval Flow](ctp:api:type:ApprovalFlow) was rejected.
     */
    public string $rejectionReason;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'rejectionReason' => is_string($value) ? $this->rejectionReason = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
