<?php

declare(strict_types=1);
namespace professionalweb\IntegrationHub\IntegrationHubAggregation\Models;

use professionalweb\IntegrationHub\IntegrationHubCommon\Interfaces\Models\SubsystemOptions;

/**
 * Options for get item subsystem
 * @package professionalweb\IntegrationHub\IntegrationHubAggregation\Models
 */
class GetItemOptions implements SubsystemOptions
{

    /**
     * Get available fields for mapping
     */
    public function getAvailableFields(): array
    {
        return [
            'id' => 'Id',
        ];
    }

    /**
     * Get array fields, that subsystem generates
     */
    public function getAvailableOutFields(): array
    {
        return [];
    }

    /**
     * Get service settings
     */
    public function getOptions(): array
    {
        return [
            'namespace' => [
                'name' => 'Namespace',
                'type' => 'string',
            ],
        ];
    }
}