<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Approver;

final class DisjunctionDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'or_',
    ];

    protected const array PROPERTY_MAP = [
        'or' => 'or_',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'or_' => 'or',
    ];

    protected const array VALIDATION = [
        'or_' => [
            'minItems' => 1,
        ],
    ];

    /**
     * Any of the nested approvers must approve in order for the disjunction to be considered approved.
     */
    public \CommercetoolsSDK\Collections\Approver\DisjunctionDraft\OrCollection $or_ {
        set {
            $this->assigning('or_', $value);
            $this->or_ = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'or' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->or_ = new \CommercetoolsSDK\Collections\Approver\DisjunctionDraft\OrCollection(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Rule\ApproverDraft::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
