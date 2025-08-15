<?php

namespace App\Console\Commands;

use App\Models\Group_staff;
use App\User;
use Illuminate\Console\Command;

class DeleteNEUserFromGroupStaff extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'groupstaff:remove';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // Get all user IDs from group_staff table
        $groupStaffUserIds = Group_staff::pluck('user_id')->unique()->values()->toArray();
        
        // Get all existing user IDs from users table
        $existingUserIds = User::pluck('id')->toArray();
        
        // Find user IDs that are in group_staff but not in users table
        $nonExistentUserIds = array_diff($groupStaffUserIds, $existingUserIds);
        
        if (!empty($nonExistentUserIds)) {
            // Delete records from group_staff table where user doesn't exist
            $deletedCount = Group_staff::whereIn('user_id', $nonExistentUserIds)->delete();
            $this->info($deletedCount . ' records removed from group_staff table for non-existent users.');
        } else {
            $this->info('No non-existent users found in group_staff table.');
        }
    }
}
