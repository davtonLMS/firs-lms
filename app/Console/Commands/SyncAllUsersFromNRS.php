<?php

namespace App\Console\Commands;

use App\Jobs\SyncUserFromNRSJob;
use App\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class SyncAllUsersFromNRS extends Command
{
    protected $signature = 'nrs:sync-users
                            {--chunk= : Users per job (default: config nrs_sync.chunk_size)}
                            {--queue= : Queue name (default: config nrs_sync.queue)}
                            {--emails= : Comma-separated emails to sync only those users (e.g. a@nrs.gov.ng,b@nrs.gov.ng)}
                            {--limit= : Max number of users to sync (e.g. 10 or 20); applies to "all" or to the --emails list}
                            {--dry-run : Only show how many users would be synced and exit}';

    protected $description = 'Dispatch background jobs to sync users from NRS. Sync all, or specific emails, or a limited number. Run queue workers to process jobs.';

    public function handle(): int
    {
        $chunkSize = (int) ($this->option('chunk') ?: config('nrs_sync.chunk_size', 50));
        $queue = $this->option('queue') ?: config('nrs_sync.queue', 'default');
        $dryRun = $this->option('dry-run');
        $emailsOption = $this->option('emails');
        $limitOption = $this->option('limit');

        $query = User::whereNotNull('email')->where('email', '!=', '');

        if ($emailsOption !== null && $emailsOption !== '') {
            $emails = $this->parseEmails($emailsOption);
            if (empty($emails)) {
                $this->warn('No valid emails provided. Use comma-separated list, e.g. --emails=user1@nrs.gov.ng,user2@nrs.gov.ng');
                return self::FAILURE;
            }
            $query->where(function ($q) use ($emails) {
                foreach ($emails as $email) {
                    $q->orWhereRaw('LOWER(email) = ?', [strtolower($email)]);
                }
            });
        }

        if ($limitOption !== null && $limitOption !== '') {
            $limit = (int) $limitOption;
            if ($limit < 1) {
                $this->warn('--limit must be at least 1.');
                return self::FAILURE;
            }
            $query->limit($limit);
        }

        $query->orderBy('id');
        $totalUsers = $query->count();

        if ($totalUsers === 0) {
            $this->warn('No users found for the given criteria.');
            return self::SUCCESS;
        }

        if ($dryRun) {
            $numChunks = (int) ceil($totalUsers / $chunkSize);
            $mode = $emailsOption ? 'matching --emails' : ($limitOption ? 'limited by --limit' : 'all');
            $this->info("Dry run: {$totalUsers} users would be synced in {$numChunks} jobs (chunk size: {$chunkSize}, queue: {$queue}, mode: {$mode}).");
            return self::SUCCESS;
        }

        $chunkIndex = 0;
        $dispatched = 0;

        $query->select('id')->chunk($chunkSize, function ($users) use ($queue, &$chunkIndex, &$dispatched) {
            $userIds = $users->pluck('id')->toArray();
            SyncUserFromNRSJob::dispatch($userIds, $chunkIndex)->onQueue($queue);
            $chunkIndex++;
            $dispatched++;
        });

        $mode = $emailsOption ? 'matching emails' : ($limitOption ? 'limit ' . $limitOption : 'all');
        $this->info("Dispatched {$dispatched} jobs for {$totalUsers} users ({$mode}, chunk size: {$chunkSize}, queue: {$queue}). Run: php artisan queue:work");
        return self::SUCCESS;
    }

    /**
     * Parse --emails into an array of trimmed, non-empty strings.
     */
    protected function parseEmails(?string $value): array
    {
        if ($value === null || $value === '') {
            return [];
        }
        $emails = array_map('trim', explode(',', $value));
        return array_values(array_filter($emails, fn ($e) => $e !== '' && Str::contains($e, '@')));
    }
}
