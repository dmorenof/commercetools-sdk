<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\InventoryEntry\Update;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\InventoryEntry\UpdateAction> */
final class ActionsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\InventoryEntry\UpdateAction::class;
}
