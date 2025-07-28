<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Bus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class TrackBatchableJobController extends Controller
{
    public function __invoke($batch_id)
    {
        $batch = Bus::findBatch($batch_id);

        // if ($batch->failed()) {
        //     return response()->json([
        //         'status' => 'failed',
        //         'error' => $batch->failedJob()->exception->getMessage(),
        //     ], 500);
        // }

        if ($batch->progress() == 100) {
            // Remove batch from cache
            $this->removeCache($batch->id);

            return response()->json([
                'status' => 'completed',
                'progress' => $batch->progress(),
            ]);
        }

        $this->update($batch_id, ['status' => $batch->status, 'progress' => $batch->progress()]);

        return response()->json([
            'status' => 'processing',
            'progress' => $batch->progress(),
        ]);
    }

    protected function removeCache($batchId)
    {
        if (Cache::has("batchemailstatus")) {
            $batches = json_decode(Cache::get("batchemailstatus"), true);

            if (array_key_exists($batchId, $batches)) {
                unset($batches[$batchId]);
                Cache::put("batchemailstatus", json_encode($batches));
                return true;
            }
        }

        return false;
    }

    protected function update($batchId, $data)
    {
        if (Cache::has("batchemailstatus")) {
            $batchesRaw = json_decode(Cache::get("batchemailstatus"), true);

            if (array_key_exists($batchId, $batchesRaw)) {
               $cacheBatch = $batchesRaw[$batchId];
                $batchesRaw[$batchId] = [...$cacheBatch, ...$data, "update_at"  => now()->toDateTimeString()];

                // var_dump($batchesRaw[$batchId]);

                 Cache::put("batchemailstatus", json_encode($batchesRaw));
            }
        }
    }
}
