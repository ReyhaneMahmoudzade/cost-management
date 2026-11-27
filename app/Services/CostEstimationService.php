<?php

namespace App\Services;

use App\Models\Part;

class CostEstimationService
{
    public function calculate(Part $part): array
    {
        $materialCost = 0;

        $materials = $part->partMaterials->map(function ($item) use (&$materialCost) {
            $rate = (float) ($item->material->activeRate?->rate_per_unit ?? 0);
            $quantity = (float) $item->quantity;
            $cost = $quantity * $rate;
            $materialCost += $cost;

            return [
                'material_id' => $item->material_id,
                'name' => $item->material->name,
                'quantity' => $quantity,
                'unit_price' => $rate,
                'cost' => $cost,
            ];
        });

        $processCost = 0;

        $processes = $part->partProcesses->map(function ($partProcess) use (&$processCost) {
            $process = $partProcess->process;
            $rate = (float) ($process->activeRate?->rate_per_unit ?? 0);
            $quantity = (float) $partProcess->standard_quantity;
            $baseCost = $quantity * $rate;
            $coefficient = 0;

            foreach ($partProcess->realFactorValues as $value) {
                $coefficient += (float) $value->processFactor->weight * (float) $value->coefficient_value;
            }

            $finalCost = $baseCost * $coefficient;
            $processCost += $finalCost;

            return [
                'part_process_id' => $partProcess->id,
                'process_id' => $process->id,
                'name' => $process->name,
                'quantity' => $quantity,
                'rate' => $rate,
                'base_cost' => $baseCost,
                'coefficient' => $coefficient,
                'final_cost' => $finalCost,
                'factors' => $partProcess->realFactorValues->map(function ($value) {
                    $weight = (float) $value->processFactor->weight;
                    $realValue = (float) $value->coefficient_value;

                    return [
                        'process_factor_id' => $value->process_factor_id,
                        'factor' => $value->processFactor->factor->name,
                        'weight' => $weight,
                        'value' => $realValue,
                        'result' => $weight * $realValue,
                    ];
                })->values()->all(),
            ];
        });

        return [
            'part' => [
                'id' => $part->id,
                'code' => $part->code,
                'name' => $part->name,
            ],
            'materials' => $materials->values()->all(),
            'materialCost' => $materialCost,
            'processes' => $processes->values()->all(),
            'processCost' => $processCost,
            'totalCost' => $materialCost + $processCost,
        ];
    }
}
