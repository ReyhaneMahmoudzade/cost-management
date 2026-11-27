<?php

namespace App\Services;

use App\Models\CostEstimationSnapshot;
use App\Models\Part;
use Illuminate\Support\Facades\DB;

class CostEstimationSnapshotService
{
    public function store(Part $part, array $result, float $exchangeRate, array $rateMetadata = []): CostEstimationSnapshot
    {
        $totalCostIrr = $result['totalCost'] * $exchangeRate;

        return DB::transaction(fn () => CostEstimationSnapshot::create([
            'part_id' => $part->id,
            'part_code' => $part->code,
            'part_name' => $part->name,
            'material_cost_usd' => $result['materialCost'],
            'process_cost_usd' => $result['processCost'],
            'total_cost_usd' => $result['totalCost'],
            'exchange_rate' => $exchangeRate,
            'exchange_rate_source' => $rateMetadata['source'] ?? null,
            'exchange_rate_fetched_at' => $rateMetadata['fetched_at'] ?? null,
            'exchange_rate_published_at' => $rateMetadata['published_date'] ?? null,
            'total_cost_irr' => $totalCostIrr,
            'snapshot_data' => [
                'part' => $result['part'],
                'materials' => $result['materials'],
                'processes' => $result['processes'],
                'material_cost_usd' => $result['materialCost'],
                'process_cost_usd' => $result['processCost'],
                'total_cost_usd' => $result['totalCost'],
                'exchange_rate' => $exchangeRate,
                'total_cost_irr' => $totalCostIrr,
            ],
        ]));
    }
}
