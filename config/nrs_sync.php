<?php

return [

    /*
    |--------------------------------------------------------------------------
    | NRS user sync – bulk job configuration
    |--------------------------------------------------------------------------
    |
    | Used by the scheduled command that syncs all users from NRS.
    |
    */

    /** Queue name for NRS sync jobs (default: 'default') */
    'queue' => env('NRS_SYNC_QUEUE', 'default'),

    /** Number of users per chunk job (smaller = more jobs, better parallelism; 50–100 recommended for 10k+ users) */
    'chunk_size' => (int) env('NRS_SYNC_CHUNK_SIZE', 50),

    /** Seconds to wait between processing each user inside a chunk (helps avoid NRS API rate limits; 0 = no delay) */
    'delay_between_users_seconds' => (int) env('NRS_SYNC_DELAY_BETWEEN_USERS', 1),

];
