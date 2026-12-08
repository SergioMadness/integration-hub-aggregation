<?php

declare(strict_types=1);
namespace professionalweb\IntegrationHub\IntegrationHubAggregation\Interfaces\Repositories;

use professionalweb\IntegrationHub\IntegrationHubCommon\Interfaces\Repositories\Repository;
use professionalweb\IntegrationHub\IntegrationHubAggregation\Models\db\Aggregation;

/**
 * Interface for repository to work with aggregations
 * @package professionalweb\IntegrationHub\IntegrationHubAggregation\Interfaces\Repositories
 */
interface AggregationRepository extends Repository
{
    /**
     * Aggregate and save data
     *
     * @return Aggregation
     */
    public function aggregate(string $namespace, string $id, array $data, bool $autoCreate = false): ?Aggregation;

    /**
     * Get data by namespace and id
     *
     * @return array|null
     */
    public function getData(string $namespace, string $id): ?array;
}