<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Customers\Search;

final class IndexingStatus extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/customers/search/indexing-status [operationId: get.by.projectKey.customers.search.indexing-status] */
    /**
     * Get indexing status of Customer Search
     *
     * Returns the indexing status of the Customer Search for a Project.
     */
    public static function get(string $projectKey): \CommercetoolsSDK\DTOs\Customer\SearchIndexingStatus\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Customers\Search\IndexingStatus::class)->get($projectKey);
    }
}
