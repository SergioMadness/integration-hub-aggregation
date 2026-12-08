<?php

declare(strict_types=1);
namespace professionalweb\IntegrationHub\IntegrationHubAggregation\Repositories;

use Illuminate\Support\Carbon;
use professionalweb\IntegrationHub\IntegrationHubDB\Abstractions\BaseRepository;
use professionalweb\IntegrationHub\IntegrationHubAggregation\Models\db\Aggregation;
use professionalweb\IntegrationHub\IntegrationHubAggregation\Interfaces\Repositories\AggregationRepository as IAggregationRepository;

/**
 * Repository to work with aggregations
 * @package professionalweb\IntegrationHub\IntegrationHubAggregation\Repositories
 */
class AggregationRepository extends BaseRepository implements IAggregationRepository
{

    public bool $noNeedWebsite = true;

    public function __construct()
    {
        $this->setModelClass(Aggregation::class);
    }

    /**
     * Aggregate and save data
     *
     * @return Aggregation
     */
    public function aggregate(string $namespace, string $id, array $data, bool $autoCreate = false): ?Aggregation
    {
        /** @var Aggregation $model */
        $model = Aggregation::query()->where([
            'group'   => $namespace,
            'item_id' => $id,
        ])->first();

        if ($model === null && !$autoCreate) {
            return null;
        }
        if ($model === null) {
            $model = new Aggregation([
                'group'   => $namespace,
                'item_id' => $id,
                'data'    => [],
            ]);
        }

        $model->data = array_merge($model->data, $data);
        $model->save();

        return $model;
    }

    /**
     * Get data by namespace and id
     *
     * @return array|null
     */
    public function getData(string $namespace, string $id): ?array
    {
        /** @var Aggregation $model */
        $model = Aggregation::query()->where('group', $namespace)->where('item_id', $id)->first();

        return $model !== null ? $model->data : [];
    }

    /**
     * Get last item date
     *
     * @return Carbon
     */
    public function getLastItemDate(string $namespace): ?Carbon
    {
        /** @var Aggregation $model */
        $model = Aggregation::query()->where('group', $namespace)->select(['updated_at'])->orderBy('updated_at', 'desc')->first();

        return $model !== null ? $model->updated_at : null;
    }
}
