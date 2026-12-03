<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\BusinessUnits\Search;

final class IndexingStatus extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/business-units/search/indexing-status [operationId: get.by.projectKey.business-units.search.indexing-status] */
    /**
     * Get indexing status of Business Unit Search
     *
     * Returns the indexing status of the Business Unit Search for a Project.
     */
    public static function get(string $projectKey): \CommercetoolsSDK\DTOs\BusinessUnit\SearchIndexingStatus\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\BusinessUnits\Search\IndexingStatus::class)->get($projectKey);
    }
}
