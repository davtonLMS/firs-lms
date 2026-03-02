<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        //
        'App\Console\Commands\SetInvoice',
        'App\Console\Commands\CourseReminder',
        'App\Console\Commands\SetCourseUserStatus',
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command('command:setinvoice')->daily();
        $schedule->command('command:courseReminder')->daily();
        $schedule->command('command:courseStartDateReminder')->daily();
        $schedule->command('command:setCourseUserStatus')->hourly();
        $schedule->command('command:setCourseUserStatus')->daily();
        // Sync all users from NRS in background (dispatches chunked jobs; run queue workers to process)
        $schedule->command('nrs:sync-users')->monthly();
        // $schedule->command('command:groupstaff:remove')->daily();
        // $schedule->command('courses:check-expired')->daily();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}



