<?php

namespace App\Jobs;

use App\Services\NRSUserSyncService;
use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SyncUserFromNRSJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Number of times to attempt the job (whole chunk retry).
     */
    public int $tries = 3;

    /**
     * Backoff in seconds before retrying (exponential: 60, 120, 240).
     */
    public array $backoff = [60, 120, 240];

    /**
     * Time in seconds the job can run before being considered failed.
     * 50 users × ~5s each = ~250s; use 600 to be safe.
     */
    public int $timeout = 600;

    /**
     * @param array<int> $userIds User IDs to sync from NRS
     */
    public function __construct(
        protected array $userIds,
        protected int $chunkIndex = 0
    ) {
        $this->onQueue(config('nrs_sync.queue', 'default'));
    }

    public function handle(NRSUserSyncService $syncService): void
    {
        $users = User::whereIn('id', $this->userIds)
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->get();

        $delayBetweenUsers = (int) config('nrs_sync.delay_between_users_seconds', 1);
        $updated = 0;
        $failed = 0;

        foreach ($users as $user) {
            try {
                $syncService->syncUserFromNRS($user);
                $updated++;
            } catch (\Throwable $e) {
                $failed++;
                Log::warning('SyncUserFromNRSJob: failed for user', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'error' => $e->getMessage(),
                ]);
            }

            if ($delayBetweenUsers > 0) {
                sleep($delayBetweenUsers);
            }
        }

        Log::info('SyncUserFromNRSJob: chunk completed', [
            'chunk_index' => $this->chunkIndex,
            'total' => $users->count(),
            'updated' => $updated,
            'failed' => $failed,
        ]);
    }
}
