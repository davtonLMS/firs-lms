<?php

namespace App\Actions;

use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Cache;

class BatchCacheHandler
{

    public function store(string $key = "batchemailstatus", string $type, $batch)
    {
        $batch = Bus::findBatch($batch);

        $batches = json_decode(Cache::get($key, '{}'), true);

        $batches[$batch->id] = [
            'batchId' => $batch->id,
            'progress' => $batch->progress(),
            "type" => $type,
            'status' => $batch->status,
            'update_at' => now()->toDateTimeString()
        ];

        Cache::put($key,  json_encode($batches));

        return $batch;
    }

    public function update($key, $batchId)
    {
        $batch = Bus::findBatch($batchId);

        $batchesRaw = json_decode(Cache::get($key), true);

        if ($batch->progress() == 100) {
            unset($batchesRaw[$batchId]);
            Cache::put($key,  json_encode($batchesRaw));
        } else {
            $currentBatchRecord = $batchesRaw[$batchId];
            $batchesRaw[$batchId] = [
                ...$currentBatchRecord,
                'status' => $batch->status,
                'update_at' => now()->toDateTimeString()
            ];

            Cache::put($key,  json_encode($batchesRaw));
        }

        return $batch;
    }
}
