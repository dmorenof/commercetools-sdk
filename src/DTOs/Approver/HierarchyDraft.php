<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Approver;

/**
 * Describes the sequence in which [Associates](ctp:api:type:Associate) can approve an [Order](ctp:api:type:Order).
 */
final class HierarchyDraft extends \Dmorenof\SdkRuntime\DTO
{
    public const array REQUIRED_FIELDS = [
        'tiers',
    ];

    protected const array VALIDATION = [
        'tiers' => [
            'minItems' => 1,
            'maxItems' => 5,
        ],
    ];

    /**
     * Nested conjunctions representing tiers of approvers in a hierarchy.
     */
    public \CommercetoolsSDK\Collections\Approver\HierarchyDraft\TiersCollection $tiers {
        set {
            $this->assigning('tiers', $value);
            $this->tiers = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'tiers' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->tiers = new \CommercetoolsSDK\Collections\Approver\HierarchyDraft\TiersCollection(\Dmorenof\SdkRuntime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Approver\ConjunctionDraft::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
