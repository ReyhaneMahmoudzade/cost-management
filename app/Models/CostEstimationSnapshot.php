<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CostEstimationSnapshot extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'snapshot_data' => 'array',
            'exchange_rate_fetched_at' => 'datetime',
            'exchange_rate_published_at' => 'date',
        ];
    }

    public function part()
    {
        return $this->belongsTo(Part::class);
    }
}
