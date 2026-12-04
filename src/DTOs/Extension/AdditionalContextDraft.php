<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Extension;

/**
 * Draft for [ExtensionAdditionalContext](ctp:api:type:ExtensionAdditionalContext).
 */
final class AdditionalContextDraft extends \SDKGenerator\Runtime\DTO
{
    /**
     * Whether the payload sent to the API Extension should include an [`oldResource`](ctp:api:type:ExtensionInput) field with the state of the resource before the update.
     * This only applies to `Update` actions. For `Create` actions, `oldResource` is not included.
     */
    public bool $includeOldResource;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'includeOldResource' => is_bool($value) ? $this->includeOldResource = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
