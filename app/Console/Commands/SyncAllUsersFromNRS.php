<?php

namespace App\Console\Commands;

use App\Jobs\SyncUserFromNRSJob;
use App\User;
use Illuminate\Console\Command;

class SyncAllUsersFromNRS extends Command
{
    protected $signature = 'nrs:sync-users
                            {--chunk= : Users per job (default: config nrs_sync.chunk_size)}
                            {--queue= : Queue name (default: config nrs_sync.queue)}
                            {--dry-run : Only show how many users would be synced and exit}';

    protected $description = 'Dispatch background jobs to sync all users from NRS (chunked for 10k+ users). Run queue workers to process jobs.';

    public function handle(): int
    {
        $chunkSize = (int) ($this->option('chunk') ?: config('nrs_sync.chunk_size', 50));
        $queue = $this->option('queue') ?: config('nrs_sync.queue', 'default');
        $dryRun = $this->option('dry-run');

        $totalUsers = User::whereNotNull('email')
            ->where('email', '!=', '')
            ->count();

        if ($totalUsers === 0) {
            $this->warn('No users with email found.');
            return self::SUCCESS;
        }

        if ($dryRun) {
            $numChunks = (int) ceil($totalUsers / $chunkSize);
            $this->info("Dry run: {$totalUsers} users would be synced in {$numChunks} jobs (chunk size: {$chunkSize}, queue: {$queue}).");
            return self::SUCCESS;
        }

        $chunkIndex = 0;
        $dispatched = 0;

        User::whereNotNull('email')
            ->where('email', '!=', '')
            ->select('id')
            ->orderBy('id')
            ->chunk($chunkSize, function ($users) use ($queue, &$chunkIndex, &$dispatched) {
                $userIds = $users->pluck('id')->toArray();
                SyncUserFromNRSJob::dispatch($userIds, $chunkIndex)->onQueue($queue);
                $chunkIndex++;
                $dispatched++;
            });

        $this->info("Dispatched {$dispatched} jobs for {$totalUsers} users (chunk size: {$chunkSize}, queue: {$queue}). Run: php artisan queue:work");
        return self::SUCCESS;
    }
}
