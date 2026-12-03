<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Subscriptions\ByID;

final class Health extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/subscriptions/{ID}/health [operationId: get.by.projectKey.subscriptions.by.ID.health] */
    /**
     * Get Health Status of Subscription by ID
     *
     * This endpoint can be polled by a monitoring or alerting system that checks the health of your Subscriptions. To ease integration with such systems this endpoint does not require [Authorization](/api/authorization).
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\Subscriptions\ByID\Health $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Subscriptions\ByID\Health::class)->get($identifier);
    }
}
