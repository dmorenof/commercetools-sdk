<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Approver;

final class ConjunctionDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'and_',
    ];

    protected const array PROPERTY_MAP = [
        'and' => 'and_',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'and_' => 'and',
    ];

    protected const array VALIDATION = [
        'and_' => [
            'minItems' => 1,
            'maxItems' => 10,
        ],
    ];

    /**
     * All of the nested disjunctions must be approved in order for the conjunction to be considered approved.
     */
    public \CommercetoolsSDK\Collections\Approver\ConjunctionDraft\AndCollection $and_ {
        set {
            $this->assigning('and_', $value);
            $this->and_ = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'and' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->and_ = new \CommercetoolsSDK\Collections\Approver\ConjunctionDraft\AndCollection(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Approver\DisjunctionDraft::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
