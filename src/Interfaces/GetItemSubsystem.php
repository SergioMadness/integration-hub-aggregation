<?php

declare(strict_types=1);
namespace professionalweb\IntegrationHub\IntegrationHubAggregation\Interfaces;

use professionalweb\IntegrationHub\IntegrationHubCommon\Interfaces\Services\Subsystem;

interface GetItemSubsystem extends Subsystem
{
    public const GET_AGGREGATED_ITEM_SUBSYSTEM = 'aggregation-get-item';
}