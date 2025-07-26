<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Bus;
use Illuminate\Http\Request;

class TrackBatchableJobController extends Controller
{
    public function __invoke($batch_id)
    {
        $batch =  Bus::findBatch($batch_id);

        return response()->json([
            'batchId' => $batch->id,
            'progress' => $batch->progress(),
            'status' => $batch->status,
        ]);
    }
}
