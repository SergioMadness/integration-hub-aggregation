<?php

declare(strict_types=1);
namespace professionalweb\IntegrationHub\IntegrationHubAggregation\Traits;

use professionalweb\IntegrationHub\IntegrationHubAggregation\Interfaces\Repositories\AggregationRepository;

/**
 * Trait for classes use aggregation repository
 * @package professionalweb\IntegrationHub\IntegrationHubAggregation\Traits
 */
trait UseAggregationRepository
{
    private AggregationRepository $aggregationRepository;

    public function getAggregationRepository(): AggregationRepository
    {
        return $this->aggregationRepository;
    }

    /**
     * @return UseAggregationRepository
     */
    public function setAggregationRepository(AggregationRepository $aggregationRepository): self
    {
        $this->aggregationRepository = $aggregationRepository;

        return $this;
    }
}