<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class RecurrencePolicies extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/recurrence-policies [operationId: get.by.projectKey.recurrence-policies] */
    /**
     * Query RecurrencePolicies
     *
     * Retrieves Recurrence Policies in the Project.
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\GetParams\ByProjectKey\RecurrencePolicies $params = null): \CommercetoolsSDK\DTOs\RecurrencePolicy\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\RecurrencePolicies::class)->get($projectKey, $params);
    }

    /** HEAD /{projectKey}/recurrence-policies [operationId: head.by.projectKey.recurrence-policies] */
    /**
     * Check if RecurrencePolicy exists by Query Predicate
     *
     * Checks if one or more Recurrence Policies exist for the provided query predicate. Returns a `200` status if any Recurrence Policies match the query predicate, or a [NotFound](ctp:api:type:ResourceNotFoundError) error otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\HeadParams\ByProjectKey\RecurrencePolicies $params = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\RecurrencePolicies::class)->head($projectKey, $params);
    }

    /** POST /{projectKey}/recurrence-policies [operationId: post.by.projectKey.recurrence-policies] */
    /**
     * Create RecurrencePolicy
     *
     * Creates a Recurrence Policy in the Project.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\PostParams\ByProjectKey\RecurrencePolicies $params): \CommercetoolsSDK\DTOs\RecurrencePolicy
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\RecurrencePolicies::class)->post($projectKey, $params);
    }

    /** DELETE /{projectKey}/recurrence-policies/{ID} [operationId: delete.by.projectKey.recurrence-policies.by.ID] */
    /**
     * Delete RecurrencePolicy by ID
     *
     * Deletes a Recurrence Policy in the Project.
     *
     * A Recurrence Policy can be deleted only if it is not referenced by any Embedded Price, Standalone Price, or (Custom) Line Item, otherwise a [ReferenceExists](ctp:api:type:ReferenceExistsError) error is returned.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\RecurrencePolicies\ByID $identifier, \CommercetoolsSDK\DeleteParams\ByProjectKey\RecurrencePolicies\ByID $params): \CommercetoolsSDK\DTOs\RecurrencePolicy
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\RecurrencePolicies::class)->deleteByID($identifier, $params);
    }

    /** GET /{projectKey}/recurrence-policies/{ID} [operationId: get.by.projectKey.recurrence-policies.by.ID] */
    /**
     * Get RecurrencePolicy by ID
     *
     * Retrieves a Recurrence Policy with the provided `id`.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\RecurrencePolicies\ByID $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\RecurrencePolicies\ByID $params = null): \CommercetoolsSDK\DTOs\RecurrencePolicy
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\RecurrencePolicies::class)->getByID($identifier, $params);
    }

    /** HEAD /{projectKey}/recurrence-policies/{ID} [operationId: head.by.projectKey.recurrence-policies.by.ID] */
    /**
     * Check if RecurrencePolicy exists by ID
     *
     * Checks if a Recurrence Policy exists with the provided `id`. Returns a `200` status if the Recurrence Policy exists, or a [NotFound](ctp:api:type:ResourceNotFoundError) error otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\RecurrencePolicies\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\RecurrencePolicies::class)->headByID($identifier);
    }

    /** POST /{projectKey}/recurrence-policies/{ID} [operationId: post.by.projectKey.recurrence-policies.by.ID] */
    /**
     * Update RecurrencePolicy by ID
     *
     * Updates a Recurrence Policy using one or more [update actions](/api/projects/recurrence-policies#update-actions).
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\RecurrencePolicies\ByID $identifier, \CommercetoolsSDK\PostParams\ByProjectKey\RecurrencePolicies\ByID $params): \CommercetoolsSDK\DTOs\RecurrencePolicy
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\RecurrencePolicies::class)->postByID($identifier, $params);
    }
}
